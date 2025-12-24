@extends('layouts.public')

@section('content')
@extends('layouts.public')

@section('content')
<div class="bg-gray-50 min-h-[calc(100vh-64px)] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition">Products</a>
            <span class="text-gray-300">/</span>
            <span class="text-gray-900 font-medium truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-12">
                <!-- Images Gallery -->
                <div class="p-8 bg-gray-50 flex flex-col items-center justify-center">
                    <div class="w-full aspect-[4/3] bg-white rounded-2xl shadow-sm overflow-hidden mb-6 relative">
                         @if($product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-contain p-4" 
                                 id="mainImage">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    @if($product->images->count() > 1)
                    <div class="flex gap-4 overflow-x-auto w-full pb-2 px-2 scrollbar-hide">
                        @foreach($product->images as $image)
                        <button onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'" 
                                class="flex-shrink-0 w-20 h-20 border-2 border-transparent hover:border-blue-500 rounded-lg overflow-hidden transition focus:outline-none focus:border-blue-500">
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-8 lg:py-12 lg:pr-12">
                     <div class="mb-6">
                        <div class="flex items-center space-x-2 mb-4">
                            @foreach($product->categories as $category)
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold tracking-wide uppercase hover:bg-blue-100 transition">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">{{ $product->name }}</h1>
                        <div class="flex items-end gap-4 mb-6">
                            <p class="text-4xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            @if($product->stock < 5)
                                <p class="text-red-500 font-medium mb-1.5">Only {{ $product->stock }} left in stock!</p>
                            @else
                                <p class="text-green-600 font-medium mb-1.5">In Stock</p>
                            @endif
                        </div>
                        
                        <div class="prose prose-blue text-gray-600 leading-relaxed mb-8">
                            <p>{{ $product->description }}</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-8">
                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Sold By</h3>
                        <div class="flex items-start space-x-4 bg-gray-50 p-4 rounded-xl">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-xl font-bold text-blue-600 shadow-sm border border-gray-100">
                                    {{ substr($product->umkm->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 text-lg mb-1">{{ $product->umkm->name }}</h4>
                                <p class="text-gray-500 text-sm mb-4">{{ $product->umkm->address }}</p>
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $product->umkm->phone) }}?text=Hello, I am interested in your product: {{ $product->name }}" 
                                   target="_blank" 
                                   class="inline-flex items-center justify-center w-full bg-green-500 text-white font-bold py-3 px-6 rounded-xl hover:bg-green-600 transition shadow-lg shadow-green-500/30 transform hover:-translate-y-0.5">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                    Chat on WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
