<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Perfume::with(['brand', 'category'])->where('is_active', true);

        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            default => $query->latest(),
        };

        $perfumes = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $brandsList = Brand::where('is_active', true)->get();

        return view('shop', compact('perfumes', 'categories', 'brandsList'));
    }

    public function show($slug)
    {
        $perfume = Perfume::with(['brand', 'category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedPerfumes = Perfume::with(['brand', 'category'])
            ->where('is_active', true)
            ->where('id', '!=', $perfume->id)
            ->where(function ($q) use ($perfume) {
                if ($perfume->category_id) {
                    $q->where('category_id', $perfume->category_id);
                }
                if ($perfume->brand_id) {
                    $q->orWhere('brand_id', $perfume->brand_id);
                }
            })
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('product-details', compact('perfume', 'relatedPerfumes'));
    }
}
