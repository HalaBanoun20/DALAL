<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Perfume;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::where('is_active', true)
            ->withCount('perfumes')
            ->get();

        return view('brands', compact('brands'));
    }

    public function show($slug)
    {
        $brand = Brand::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $perfumes = Perfume::with('category')
            ->where('brand_id', $brand->id)
            ->where('is_active', true)
            ->paginate(12);

        return view('brand-details', compact('brand', 'perfumes'));
    }
}
