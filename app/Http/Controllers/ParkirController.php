<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Illuminate\Http\Request;

class ParkirController extends Controller
{
    //
    
public function index(Request $request)
    {
        $parkirs = Parkir::query()
        ->when($request->q, function ($query, $q) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nomor_plat', 'like', "%{$q}%")
                    ->orWhere('nama_pemilik', 'like', "%{$q}%");
            });
        })
        ->when($request->jenis, function ($query, $jenis) {
            $query->where('jenis_kendaraan', $jenis);
        })
        ->paginate(6)
        ->withQueryString();

        return view('page.parkir', compact('parkirs'));
    }


    public function show($id)

    {
        $parkir = Parkir::findOrfail($id);

        return view('page.parkir-detail', compact('parkir'));
    }

    
    
}
