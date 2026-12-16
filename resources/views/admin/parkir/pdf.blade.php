<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Parkir</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h2 { margin: 0; font-size: 16px; }
        .kop p { margin: 2px 0 0; font-size: 10px; }
        h3 { text-align: center; margin: 8px 0 4px; font-size: 13px; }
        .meta { margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px; vertical-align: middle; }
        th { background: #e9ecef; text-align: center; }
        td.c { text-align: center; }
        img { width: 70px; height: 52px; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { border: 0; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>SEKUR PARKING</h2>
        <p>Sistem Informasi Data Kendaraan Parkir - Universitas Pamulang</p>
    </div>

    <h3>LAPORAN DATA KENDARAAN PARKIR</h3>
    <div class="meta">
        Dicetak: {{ now()->format('d-m-Y H:i') }} &nbsp;|&nbsp; Total data: {{ $parkirs->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:10%">Gambar</th>
                <th style="width:9%">ID Parkir</th>
                <th style="width:12%">Nomor Plat</th>
                <th style="width:10%">Jenis</th>
                <th style="width:18%">Nama Pemilik</th>
                <th style="width:13%">Jam Masuk</th>
                <th style="width:13%">Jam Keluar</th>
                <th style="width:11%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($parkirs as $parkir)
                @php
                    // Gambar disisipkan sebagai base64 supaya pasti tampil di PDF
                    $src = null;
                    if ($parkir->gambar) {
                        $path = public_path('images/' . $parkir->gambar);
                        if (file_exists($path)) {
                            $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                            $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                            $src  = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($path));
                        }
                    }
                @endphp
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">
                        @if ($src)
                            <img src="{{ $src }}" alt="{{ $parkir->nomor_plat }}">
                        @else
                            -
                        @endif
                    </td>
                    <td class="c">{{ $parkir->id_parkir }}</td>
                    <td class="c">{{ $parkir->nomor_plat }}</td>
                    <td class="c">{{ $parkir->jenis_kendaraan }}</td>
                    <td>{{ $parkir->nama_pemilik }}</td>
                    <td class="c">{{ $parkir->jam_masuk->format('d-m-Y H:i') }}</td>
                    <td class="c">{{ $parkir->jam_keluar ? $parkir->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                    <td class="c">{{ $parkir->jam_keluar ? 'Sudah Keluar' : 'Masih Parkir' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="c">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td style="width:70%"></td>
            <td>
                Tangerang Selatan, {{ now()->format('d-m-Y') }}<br>
                Admin<br><br><br><br>
                ( {{ Auth::user()->name ?? 'Administrator' }} )
            </td>
        </tr>
    </table>
</body>
</html>
