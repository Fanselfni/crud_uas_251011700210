@extends('layouts.app')

@section('title', 'Data Parkir')

@section('content')
<div class="container flex-grow-1 py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Data Kendaraan Parkir</h2>
        <p class="text-muted">Daftar kendaraan yang tercatat di area parkir</p>
    </div>

    {{-- Pencarian & filter --}}
    <form method="GET" action="{{ route('parkir.index') }}" class="row g-2 justify-content-center mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                placeholder="Cari nomor plat atau nama pemilik...">
        </div>
        <div class="col-md-3">
            <select name="jenis" class="form-select">
                <option value="">Semua Jenis</option>
                @foreach (['Motor', 'Mobil', 'Truk', 'Bus'] as $jenis_kendaraan)
                    <option value="{{ $jenis_kendaraan }}" @selected(request('jenis') == $jenis_kendaraan)>{{ $jenis_kendaraan }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($parkirs as $parkir)
            @php $jam_keluar = $parkir->jam_keluar; @endphp
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $parkir->gambar ? asset('images/' . $parkir->gambar): 'https://placehold.co/600x400?text=No+Image' }}"
                    alt="{{ $parkir->nomor_plat }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge {{ $jam_keluar ? 'bg-success' : 'bg-warning text-dark' }} mb-2">
                            {{ $jam_keluar ? 'Sudah Keluar' : 'Masih Parkir' }}
                        </span>
                        <h5 class="card-title fw-bold mb-1">{{ $parkir->nomor_plat }}</h5>
                        <small class="text-muted d-block mb-3">ID: {{ $parkir->id_parkir }}</small>
                        <p class="card-text mb-1"><i class="bi bi-person"></i> {{ $parkir->nama_pemilik }}</p>
                        <p class="card-text mb-0"><i class="bi bi-car-front"></i> {{ $parkir->jenis_kendaraan }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <div class="mb-2">
                            <small class="text-muted d-block">
                                Masuk : {{ \Carbon\Carbon::parse($parkir->jam_masuk)->format('d M Y, H:i') }}
                            </small>
                            <small class="text-muted d-block">
                                Keluar : {{ $jam_keluar ? \Carbon\Carbon::parse($jam_keluar)->format('d M Y, H:i') : '-' }}
                            </small>
                        </div>
                        <a href="{{ route('parkir.show', $parkir->id) }}" class="btn btn-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <h5>Data parkir tidak ditemukan.</h5>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $parkirs->withQueryString()->links() }}
    </div>
</div>
@endsection
