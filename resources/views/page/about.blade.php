@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
<div class="container flex-grow-1 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Tentang Aplikasi</h2>
        <p class="text-muted">Sistem pencatatan data kendaraan parkir berbasis web</p>
    </div>

    <div class="row g-4 align-items-center mb-5">
        <div class="col-md-6">
            <img src="https://placehold.co/600x400?text=About" class="img-fluid rounded-4 shadow-sm" alt="Tentang">
        </div>
        <div class="col-md-6">
            <h4 class="fw-bold">Apa itu aplikasi ini?</h4>
            <p class="text-muted">
                Aplikasi ini adalah sistem informasi untuk mencatat data kendaraan yang masuk 
                dan keluar dari area parkir. Dengan aplikasi ini, pengelola parkir dapat 
                dengan mudah memantau jumlah kendaraan, jenis kendaraan, serta informasi 
                pemilik kendaraan.
            </p>
        </div>
    </div>

    <h4 class="fw-bold text-center mb-4">Teknologi yang Digunakan</h4>
    <div class="row g-3 text-center mb-5">
        @foreach (['Laravel 12', 'MySQL', 'Bootstrap 5', 'jQuery & DataTables'] as $tech)
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm"><div class="card-body fw-semibold">{{ $tech }}</div></div>
            </div>
        @endforeach
    </div>
</div>
@endsection
