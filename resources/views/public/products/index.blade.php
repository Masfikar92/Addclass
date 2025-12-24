@extends('layouts.public')

@section('content')
@extends('layouts.public')

@section('content')
<!-- Header/Search Section -->
<div class="bg-white border-b border-gray-100 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <form action="{{ route('products.index') }}" method="GET" class="relative max-w-3xl mx-auto">
            <div class="relative">
                <input type="text" name="search" 
                    placeholder="Search for products, UMKM, or categories..." 
                    class="w-full pl-12 pr-4 py-4 bg-gray-50 border-0 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all shadow-sm" 
                    value="{{ request('search') }}">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <button type="submit" class="absolute inset-y-2 right-2 px-6 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8 lg:gap-12">
        <!-- Sidebar Filters -->
        <div class="hidden md:block w-64 flex-shrink-0">
            <div class="sticky top-40 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-6 text-lg">Categories</h3>
                <nav class="space-y-2">
                    <a href="{{ route('products.index') }}" 
                       class="block px-4 py-2.5 rounded-lg text-sm font-medium transition-colors {{ !request('category') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        All Categories
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                       class="block px-4 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request('category') == $category->slug ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        {{ $category->name }}
                    </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Mobile Filter Dropdown (Visible only on small screens) -->
        <div class="md:hidden mb-6">
            <select onchange="window.location.href=this.value" class="w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="{{ route('products.index') }}">All Categories</option>
                @foreach($categories as $category)
                <option value="{{ route('products.index', ['category' => $category->slug]) }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Product Grid -->
        <div class="flex-1">
            <div class="mb-6 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">
                     @if(request('search'))
                        Search results for "{{ request('search') }}"
                    @elseif(request('category'))
                        Category: {{ $categories->firstWhere('slug', request('category'))->name ?? request('category') }}
                    @else
                        All Products
                    @endif
                </h2>
                <span class="text-sm text-gray-500">{{ $products->total() }} items found</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col h-full overflow-hidden">
                    <a href="{{ route('products.show', $product->slug) }}" class="relative block overflow-hidden h-56 w-full">
                        @if($product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                <span class="text-sm">No Image</span>
                            </div>
                        @endif
                        @if($product->stock < 5 && $product->stock > 0)
                            <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">Low Stock</span>
                        @endif
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="mb-3">
                            <span class="text-xs font-medium text-blue-600 uppercase tracking-wide bg-blue-50 px-2 py-1 rounded">{{ $product->umkm->name }}</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 leading-tight group-hover:text-blue-700 transition-colors">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-50">
                            <span class="text-lg font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <a href="{{ route('products.show', $product->slug) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-full transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-20 bg-gray-50 rounded-3xl border border-dashed border-gray-300">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter to find what you're looking for.</p>
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Clear filters
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
