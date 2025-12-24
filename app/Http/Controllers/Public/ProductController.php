<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Product::with('umkm', 'categories')->where('status', 'active');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('umkm')) {
            $query->whereHas('umkm', function($q) use ($request) {
                $q->where('id', $request->umkm);
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = \App\Models\Category::all();

        return view('public.products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = \App\Models\Product::with('umkm', 'categories', 'images')
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        return view('public.products.show', compact('product'));
    }
    
    public function welcome()
    {
        $latestProducts = \App\Models\Product::with('umkm', 'images')
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();
            
        $categories = \App\Models\Category::take(6)->get();
        
        return view('welcome', compact('latestProducts', 'categories'));
    }
}
