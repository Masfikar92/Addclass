@extends('layouts.public')

@section('content')
@extends('layouts.public')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 text-white">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6 drop-shadow-sm">
            Support Local. <span class="text-yellow-300">Buy Authentic.</span>
        </h1>
        <p class="text-xl md:text-2xl mb-10 text-blue-100 max-w-2xl mx-auto font-light leading-relaxed">
            Discover unique, high-quality products from local UMKM in your area directly from the makers.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('products.index') }}" class="px-8 py-4 bg-yellow-400 text-blue-900 rounded-full font-bold text-lg hover:bg-yellow-300 shadow-lg shadow-yellow-400/20 transition transform hover:-translate-y-1">
                Start Exploring
            </a>
            <a href="#" class="px-8 py-4 bg-white/10 backdrop-blur border border-white/30 text-white rounded-full font-bold text-lg hover:bg-white/20 transition">
                Learn More
            </a>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Browse Categories</h2>
            <p class="mt-4 text-lg text-gray-600">Find exactly what you're looking for by exploring our curated categories.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-blue-200 transition-all duration-300 transform hover:-translate-y-1 text-center">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                    <span class="text-xl font-bold">{{ substr($category->name, 0, 1) }}</span>
                </div>
                <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h3>
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Latest Products Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-end mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">New Arrivals</h2>
                <p class="mt-2 text-gray-600">Fresh products just added by our community.</p>
            </div>
            <a href="{{ route('products.index') }}" class="group inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition">
                View All Products
                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($latestProducts as $product)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col h-full overflow-hidden">
                <a href="{{ route('products.show', $product->slug) }}" class="relative block overflow-hidden h-56 w-full">
                     @if($product->images->count() > 0)
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                    @if($product->stock < 5 && $product->stock > 0)
                        <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">Low Stock</span>
                    @endif
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="mb-3">
                        <a href="#" class="text-xs font-medium text-blue-600 uppercase tracking-wide hover:underline inline-block bg-blue-50 px-2 py-1 rounded">{{ $product->umkm->name }}</a>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2 leading-tight group-hover:text-blue-700 transition-colors">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-50">
                        <span class="text-lg font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="text-gray-400 hover:text-blue-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
