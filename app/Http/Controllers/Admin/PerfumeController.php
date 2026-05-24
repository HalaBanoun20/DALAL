<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use App\Models\Brand;
use App\Models\Category;
use App\Http\Requests\StorePerfumeRequest;
use Illuminate\Support\Facades\Storage;

class PerfumeController extends Controller
{
    public function index()
    {
        $perfumes = Perfume::with(['brand', 'category'])->latest()->paginate(15);
        $categories = Category::where('is_active', true)->get();
        return view('admin.perfumes.index', compact('perfumes', 'categories'));
    }

    public function create()
    {
        $brands = Brand::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        return view('admin.perfumes.create', compact('brands', 'categories'));
    }

    public function show(Perfume $perfume)
    {
        return redirect()->route('admin.perfumes.edit', $perfume->id);
    }

    public function store(StorePerfumeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('perfumes', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        Perfume::create($data);

        return redirect()->route('admin.perfumes.index')
            ->with('success', 'Perfume created successfully.');
    }

    public function edit($id)
    {
        $perfume = Perfume::findOrFail($id);
        $brands = Brand::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        return view('admin.perfumes.edit', compact('perfume', 'brands', 'categories'));
    }

    public function update(StorePerfumeRequest $request, $id)
    {
        $perfume = Perfume::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($perfume->image) {
                Storage::disk('public')->delete($perfume->image);
            }
            $data['image'] = $request->file('image')->store('perfumes', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $perfume->update($data);

        return redirect()->route('admin.perfumes.index')
            ->with('success', 'Perfume updated successfully.');
    }

    public function destroy($id)
    {
        $perfume = Perfume::findOrFail($id);

        if ($perfume->image) {
            Storage::disk('public')->delete($perfume->image);
        }

        $perfume->delete();

        return redirect()->route('admin.perfumes.index')
            ->with('success', 'Perfume deleted successfully.');
    }
}
