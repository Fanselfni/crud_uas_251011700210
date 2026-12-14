@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container flex-grow-1 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Hubungi Kami</h2>
        <p class="text-muted">Punya pertanyaan seputar data parkir? Silakan kirim pesan.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Kontak</h5>
                    <p class="mb-2"><strong>Alamat</strong><br>
                        <span class="text-muted">Jl. Puspitek Raya No 10, Serpong, Tangerang Selatan</span></p>
                    <p class="mb-2"><strong>Telepon</strong><br>
                        <span class="text-muted">(021) 742 7010</span></p>
                    <p class="mb-2"><strong>Email</strong><br>
                        <span class="text-muted">sistem_informasi@unpam.ac.id</span></p>
                    <p class="mb-0"><strong>Jam Operasional</strong><br>
                        <span class="text-muted">Senin - Jumat, 08.00 - 17.00 WIB</span></p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Kirim Pesan</h5>
                    <div id="alert-kontak" class="alert alert-success d-none">Pesan berhasil dikirim. Terima kasih!</div>
                    <form id="form-kontak">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea rows="4" class="form-control" required></textarea>
                        </div>
                        <button class="btn btn-primary">Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('form-kontak').addEventListener('submit', function (e) {
        e.preventDefault();
        document.getElementById('alert-kontak').classList.remove('d-none');
        this.reset();
    });
</script>
@endsection
