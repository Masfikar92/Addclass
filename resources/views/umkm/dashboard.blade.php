@extends('layouts.umkm')

@section('header', 'My Dashboard')

@section('content')
@if(!$umkm)
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded-r shadow-sm flex items-start" role="alert">
        <svg class="w-6 h-6 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <div>
            <p class="font-bold text-lg">Attention Needed</p>
            <p>You haven't set up your UMKM profile yet. Please contact the administrator to register your UMKM.</p>
        </div>
    </div>
@else
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h3 class="text-2xl font-bold text-gray-800">Welcome back, {{ Auth::user()->name }}</h3>
            <p class="text-gray-500 mt-1">Managing: <span class="font-semibold text-gray-700">{{ $umkm->name }}</span> <span class="px-2 py-0.5 rounded-full text-xs font-bold uppercase bg-green-100 text-green-700 ml-2">{{ ucfirst($umkm->status) }}</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Total Products Stats -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-all hover:shadow-md">
            <div class="p-4 rounded-xl bg-blue-50 text-blue-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Products</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $totalProducts }}</h3>
            </div>
        </div>

        <!-- Active Products Stats -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-all hover:shadow-md">
            <div class="p-4 rounded-xl bg-green-50 text-green-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Active Products</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $activeProducts }}</h3>
            </div>
        </div>
    </div>
@endif
@endsection
