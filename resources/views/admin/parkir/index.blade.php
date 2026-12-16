@extends('admin.template')

@section('title', 'Data Parkir')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Kendaraan Parkir</h3>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('admin.parkir.create') }}" class="btn btn-primary">+ Tambah Data</a>
        <a href="{{ route('admin.parkir.pdf') }}" class="btn btn-danger" target="_blank">Export PDF</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle w-100" id="tabel_parkir">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>ID Parkir</th>
                        <th>Nomor Plat</th>
                        <th>Jenis</th>
                        <th>Nama Pemilik</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($parkirs as $parkir)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($parkir->gambar)
                                    <img src="{{ asset('images/' . $parkir->gambar) }}" alt="{{ $parkir->nomor_plat }}"
                                        class="img-thumbnail" style="width:80px;height:60px;object-fit:cover;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $parkir->id_parkir }}</td>
                            <td class="fw-semibold">{{ $parkir->nomor_plat }}</td>
                            <td>{{ $parkir->jenis_kendaraan }}</td>
                            <td>{{ $parkir->nama_pemilik }}</td>
                            <td>{{ $parkir->jam_masuk->format('d-m-Y H:i') }}</td>
                            <td>{{ $parkir->jam_keluar ? $parkir->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                            <td>
                                <span class="badge {{ $parkir->jam_keluar ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $parkir->jam_keluar ? 'Sudah Keluar' : 'Masih Parkir' }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.parkir.edit', $parkir->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.parkir.destroy', $parkir->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data {{ $parkir->nomor_plat }}?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#tabel_parkir').DataTable({
            pageLength: 10,
            columnDefs: [{ orderable: false, targets: [1, 9] }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        });
    });
</script>
@endsection
