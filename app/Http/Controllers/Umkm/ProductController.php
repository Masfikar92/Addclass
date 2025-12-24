<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('umkm.dashboard')->with('error', 'Please complete your UMKM profile first.');
        }

        $products = $umkm->products()->with('categories')->latest()->paginate(10);
        return view('umkm.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('umkm.dashboard')->with('error', 'Please complete your UMKM profile first.');
        }

        $categories = \App\Models\Category::all();
        return view('umkm.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('umkm.dashboard')->with('error', 'Please complete your UMKM profile first.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        $validated['umkm_id'] = $umkm->id;

        $product = \App\Models\Product::create($validated);
        $product->categories()->attach($validated['categories']);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('umkm.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $umkm = auth()->user()->umkm;
        $product = $umkm->products()->with('categories')->findOrFail($id);
        $categories = \App\Models\Category::all();
        
        return view('umkm.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $umkm = auth()->user()->umkm;
        $product = $umkm->products()->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

        $product->update($validated);
        
        if (isset($validated['categories'])) {
            $product->categories()->sync($validated['categories']);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('umkm.products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $umkm = auth()->user()->umkm;
        $product = $umkm->products()->findOrFail($id);
        $product->delete();

        return redirect()->route('umkm.products.index')->with('success', 'Product deleted successfully.');
    }
}
