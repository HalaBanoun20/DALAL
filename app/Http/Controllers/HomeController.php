<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Brand;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPerfumes = Perfume::with(['brand', 'category'])
            ->where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $newPerfumes = Perfume::with(['brand', 'category'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $brands = Brand::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();

        return view('home', compact('featuredPerfumes', 'newPerfumes', 'brands', 'categories'));
    }
}
