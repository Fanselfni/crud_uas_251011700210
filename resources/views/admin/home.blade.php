@extends('admin.template')

@section('title', 'Dashboard')

@section('content')
<h3 class="mb-1">Dashboard</h3>
<p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <small class="text-muted">Total Kendaraan</small>
            <h2 class="fw-bold text-primary mb-0">{{ $total }}</h2>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <small class="text-muted">Masih Parkir</small>
            <h2 class="fw-bold text-warning mb-0">{{ $masihParkir }}</h2>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <small class="text-muted">Sudah Keluar</small>
            <h2 class="fw-bold text-success mb-0">{{ $sudahKeluar }}</h2>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Kendaraan per Jenis</h6>
                @forelse ($perJenis as $jenis => $jumlah)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $jenis }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $jumlah }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Data Terbaru</h6>
                    <a href="{{ route('admin.parkir.index') }}" class="btn btn-sm btn-outline-primary">Kelola Data</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>ID</th><th>Plat</th><th>Pemilik</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($terbaru as $p)
                                <tr>
                                    <td>{{ $p->id_parkir }}</td>
                                    <td>{{ $p->nomor_plat }}</td>
                                    <td>{{ $p->nama_pemilik }}</td>
                                    <td>
                                        <span class="badge {{ $p->jam_keluar ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $p->jam_keluar ? 'Sudah Keluar' : 'Masih Parkir' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
