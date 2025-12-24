<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUmkm = \App\Models\Umkm::count();
        $totalProducts = \App\Models\Product::count();
        $totalCategories = \App\Models\Category::count();

        return view('admin.dashboard', compact('totalUmkm', 'totalProducts', 'totalCategories'));
    }
}
