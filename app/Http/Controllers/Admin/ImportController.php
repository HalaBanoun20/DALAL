<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportRequest;
use App\Models\Perfume;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ImportController extends Controller
{
    public function showForm()
    {
        return view('admin.perfumes.import');
    }

    public function preview(ImportRequest $request)
    {
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $headers = array_shift($rows);
        $previewData = array_slice($rows, 0, 10);

        $request->session()->put('import_file_path', $file->store('temp-imports'));

        return view('admin.perfumes.import-preview', compact('headers', 'previewData'));
    }

    public function import(ImportRequest $request)
    {
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        array_shift($rows);

        $imported = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($rows as $index => $row) {
            try {
                $perfumeName = trim($row[0] ?? '');
                $brandName = trim($row[1] ?? '');
                $categoryName = trim($row[2] ?? '');
                $description = trim($row[3] ?? '');
                $price = (float) ($row[4] ?? 0);
                $stock = (int) ($row[5] ?? 0);
                $image = trim($row[6] ?? '');

                if (empty($perfumeName)) {
                    $skipped++;
                    continue;
                }

                if (Perfume::where('name', $perfumeName)->exists()) {
                    $skipped++;
                    continue;
                }

                $brandId = null;
                if (!empty($brandName)) {
                    $brand = Brand::firstOrCreate(
                        ['name' => $brandName],
                        ['is_active' => true]
                    );
                    $brandId = $brand->id;
                }

                $categoryId = null;
                if (!empty($categoryName)) {
                    $category = Category::firstOrCreate(
                        ['name' => $categoryName],
                        ['is_active' => true]
                    );
                    $categoryId = $category->id;
                }

                $perfumeData = [
                    'name' => $perfumeName,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'brand_id' => $brandId,
                    'category_id' => $categoryId,
                    'gender' => 'unisex',
                    'is_active' => true,
                    'is_featured' => false,
                ];

                if (!empty($image) && Storage::disk('public')->exists($image)) {
                    $perfumeData['image'] = $image;
                }

                Perfume::create($perfumeData);
                $imported++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        return redirect()->route('admin.import.form')
            ->with('success', "Import completed: {$imported} imported, {$skipped} skipped, {$failed} failed.");
    }

    public function exportPerfumes()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['Perfume Name', 'Brand', 'Category', 'Description', 'Price', 'Stock', 'Image'];
        $sheet->fromArray($headers, null, 'A1');

        $perfumes = Perfume::with(['brand', 'category'])->get();
        $row = 2;

        foreach ($perfumes as $perfume) {
            $sheet->setCellValue("A{$row}", $perfume->name);
            $sheet->setCellValue("B{$row}", $perfume->brand?->name ?? '');
            $sheet->setCellValue("C{$row}", $perfume->category?->name ?? '');
            $sheet->setCellValue("D{$row}", $perfume->description);
            $sheet->setCellValue("E{$row}", $perfume->price);
            $sheet->setCellValue("F{$row}", $perfume->stock);
            $sheet->setCellValue("G{$row}", $perfume->image ?? '');
            $row++;
        }

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'perfumes-export-' . date('Y-m-d-His') . '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($tempFile);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function exportOrders()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['Order Number', 'Customer', 'Email', 'Total Amount', 'Status', 'Payment Method', 'Shipping Address', 'Order Date'];
        $sheet->fromArray($headers, null, 'A1');

        $orders = Order::with('user')->latest()->get();
        $row = 2;

        foreach ($orders as $order) {
            $sheet->setCellValue("A{$row}", $order->order_number);
            $sheet->setCellValue("B{$row}", $order->user?->name ?? '');
            $sheet->setCellValue("C{$row}", $order->user?->email ?? '');
            $sheet->setCellValue("D{$row}", $order->total_amount);
            $sheet->setCellValue("E{$row}", $order->status);
            $sheet->setCellValue("F{$row}", $order->payment_method ?? '');
            $sheet->setCellValue("G{$row}", $order->shipping_address ?? '');
            $sheet->setCellValue("H{$row}", $order->created_at->format('Y-m-d H:i:s'));
            $row++;
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'orders-export-' . date('Y-m-d-His') . '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($tempFile);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
