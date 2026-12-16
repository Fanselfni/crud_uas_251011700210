@php
    $isEdit = isset($parkir);
    $fmt = fn ($v) => $v ? \Carbon\Carbon::parse($v)->format('Y-m-d\TH:i') : '';
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="id_parkir" class="form-label">ID Parkir</label>
            <input type="text" id="id_parkir" name="id_parkir"
                class="form-control @error('id_parkir') is-invalid @enderror"
                value="{{ old('id_parkir', $isEdit ? $parkir->id_parkir : ($kodeBaru ?? '')) }}" maxlength="20">
            @error('id_parkir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="nomor_plat" class="form-label">Nomor Plat</label>
            <input type="text" id="nomor_plat" name="nomor_plat" placeholder="B 1234 CD"
                class="form-control @error('nomor_plat') is-invalid @enderror"
                value="{{ old('nomor_plat', $isEdit ? $parkir->nomor_plat : '') }}" maxlength="15">
            @error('nomor_plat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
            <select id="jenis_kendaraan" name="jenis_kendaraan"
                class="form-select @error('jenis_kendaraan') is-invalid @enderror">
                <option value="">-- Pilih Jenis --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis }}"
                        @selected(old('jenis_kendaraan', $isEdit ? $parkir->jenis_kendaraan : '') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
            @error('jenis_kendaraan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="nama_pemilik" class="form-label">Nama Pemilik</label>
            <input type="text" id="nama_pemilik" name="nama_pemilik"
                class="form-control @error('nama_pemilik') is-invalid @enderror"
                value="{{ old('nama_pemilik', $isEdit ? $parkir->nama_pemilik : '') }}" maxlength="100">
            @error('nama_pemilik') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="jam_masuk" class="form-label">Jam Masuk</label>
            <input type="datetime-local" id="jam_masuk" name="jam_masuk"
                class="form-control @error('jam_masuk') is-invalid @enderror"
                value="{{ old('jam_masuk', $isEdit ? $fmt($parkir->jam_masuk) : '') }}">
            @error('jam_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="jam_keluar" class="form-label">Jam Keluar <small class="text-muted">(kosongkan jika masih parkir)</small></label>
            <input type="datetime-local" id="jam_keluar" name="jam_keluar"
                class="form-control @error('jam_keluar') is-invalid @enderror"
                value="{{ old('jam_keluar', $isEdit ? $fmt($parkir->jam_keluar) : '') }}">
            @error('jam_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-12 mb-3">
            <label for="gambar" class="form-label">Gambar @if ($isEdit)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endif</label>
            <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
                class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($isEdit && $parkir->gambar)
                <img src="{{ asset('images/' . $parkir->gambar) }}" alt="Gambar saat ini"
                    class="img-thumbnail mt-2" style="max-height:140px;">
            @endif
        </div>

        <div class="col-md-12">
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.parkir.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
