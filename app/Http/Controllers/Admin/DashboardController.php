<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parkir;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.home', [
            'total'       => Parkir::count(),
            'masihParkir' => Parkir::whereNull('jam_keluar')->count(),
            'sudahKeluar' => Parkir::whereNotNull('jam_keluar')->count(),
            'perJenis'    => Parkir::selectRaw('jenis_kendaraan, COUNT(*) as jumlah')
                                ->groupBy('jenis_kendaraan')
                                ->pluck('jumlah', 'jenis_kendaraan'),
            'terbaru'     => Parkir::latest()->take(5)->get(),
        ]);
    }
}
