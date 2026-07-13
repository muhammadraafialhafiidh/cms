<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bidang;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBidang = Bidang::count();
        $totalLayanan = Layanan::count();
        $layananAktif = Layanan::where('is_active', true)->count();
        $layananNonaktif = Layanan::where('is_active', false)->count();

        return view('admin.dashboard', compact(
            'totalBidang', 'totalLayanan', 'layananAktif', 'layananNonaktif'
        ));
    }
}
