@extends('layouts.app')

@section('title', 'Detail Parkir')

@section('content')
@php
    $masuk  = \Carbon\Carbon::parse($parkir->jam_masuk);
    $keluar = $parkir->jam_keluar ? \Carbon\Carbon::parse($parkir->jam_keluar) : null;
@endphp
<div class="container flex-grow-1 py-4">
    <a href="{{ route('parkir.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

    <div class="card shadow-sm border-0">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $parkir->gambar ? asset('images/' . $parkir->gambar): 'https://placehold.co/600x400?text=No+Image' }}"
                    alt="{{ $parkir->nomor_plat }}" class="img-fluid w-100 h-100 rounded-start" style="object-fit: cover;">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge {{ $keluar ? 'bg-success' : 'bg-warning text-dark' }} mb-2">
                        {{ $keluar ? 'Sudah Keluar' : 'Masih Parkir' }}
                    </span>
                    <h3 class="fw-bold">{{ $parkir->nomor_plat }}</h3>
                    <table class="table table-borderless mt-3 mb-0">
                        <tr><th style="width:40%">ID Parkir</th><td>{{ $parkir->id_parkir }}</td></tr>
                        <tr><th>Nomor Plat</th><td>{{ $parkir->nomor_plat }}</td></tr>
                        <tr><th>Jenis Kendaraan</th><td>{{ $parkir->jenis_kendaraan }}</td></tr>
                        <tr><th>Nama Pemilik</th><td>{{ $parkir->nama_pemilik }}</td></tr>
                        <tr><th>Jam Masuk</th><td>{{ $masuk->format('d M Y, H:i') }}</td></tr>
                        <tr><th>Jam Keluar</th><td>{{ $keluar ? $keluar->format('d M Y, H:i') : '-' }}</td></tr>
                        <tr>
                            <th>Durasi</th>
                            <td>{{ $keluar ? $masuk->diffForHumans($keluar, true) : $masuk->diffForHumans(null, true) . ' (berjalan)' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
