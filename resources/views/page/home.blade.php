@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Hero --}}
<section class="py-5" style="background: linear-gradient(135deg, #e0e7ff 0%, #f8f9ff 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold"> Sekur Parking <span class="text-primary">Parkir Kendaraan</span></h1>
                <p class="lead text-muted">
                    Pantau data kendaraan yang masuk dan keluar area parkir secara cepat, rapi, dan transparan.
                </p>
                <a href="{{ route('parkir.index') }}" class="btn btn-primary btn-lg me-2">Lihat Data Parkir</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="img/park.jpg" alt="Parkir" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>

{{-- Statistik (opsional: kirim $total, $masihParkir, $sudahKeluar dari controller) --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h2 class="fw-bold text-primary">{{ $total ?? 0 }}</h2>
                    <p class="text-muted mb-0">Total Kendaraan Tercatat</p>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h2 class="fw-bold text-warning">{{ $masihParkir ?? 0 }}</h2>
                    <p class="text-muted mb-0">Masih Parkir</p>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h2 class="fw-bold text-success">{{ $sudahKeluar ?? 0 }}</h2>
                    <p class="text-muted mb-0">Sudah Keluar</p>
                </div></div>
            </div>
        </div>
    </div>
</section>

{{-- Parkir terbaru (opsional: kirim $terbaru dari controller) --}}
@if (isset($terbaru) && $terbaru->count())
<section class="pb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Kendaraan Terbaru</h4>
            <a href="{{ route('parkir.index') }}">Lihat semua &rarr;</a>
        </div>
        <div class="row g-4">
            @foreach ($terbaru as $parkir)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $parkir->gambar ? asset('images/' . $parkir->gambar) : 'https://placehold.co/600x400?text=No+Image' }}"
                        class="card-img-top" alt="{{ $parkir->nomor_plat }}" style="height: 180px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $parkir->nomor_plat }}</h5>
                        <p class="text-muted mb-0">{{ $parkir->jenis_kendaraan }} &middot; {{ $parkir->nama_pemilik }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Fitur --}}
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="fw-bold text-center mb-4">Kenapa Sistem Ini?</h3>
        <div class="row g-4 text-center">
            <div class="col-md-4"><h5 class="fw-bold">Pencatatan Akurat</h5>
                <p class="text-muted">Nomor plat, pemilik, jam masuk dan keluar tersimpan lengkap.</p></div>
            <div class="col-md-4"><h5 class="fw-bold">Laporan PDF</h5>
                <p class="text-muted">Admin dapat mengekspor laporan data parkir kapan saja.</p></div>
            <div class="col-md-4"><h5 class="fw-bold">Akses Aman</h5>
                <p class="text-muted">Pengelolaan data dilindungi login khusus admin.</p></div>
        </div>
    </div>
</section>
@endsection
