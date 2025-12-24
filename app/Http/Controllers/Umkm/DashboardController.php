<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
             return view('umkm.dashboard', ['umkm' => null]);
        }

        $totalProducts = $umkm->products()->count();
        $activeProducts = $umkm->products()->where('status', 'active')->count();

        return view('umkm.dashboard', compact('umkm', 'totalProducts', 'activeProducts'));
    }
}
