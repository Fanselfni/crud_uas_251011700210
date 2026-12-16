<?php

namespace Database\Seeders;

use App\Models\Parkir;
use Illuminate\Database\Seeder;

class ParkirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parkirs = [
            ['id_parkir' => 'PK-001', 'gambar' => 'gambar1.jpg', 'nomor_plat' => 'B 1234 CD', 'jenis_kendaraan' => 'Mobil', 'nama_pemilik' => 'Budi Santoso',    'jam_masuk' => '2026-12-14 07:15:00', 'jam_keluar' => null],
            ['id_parkir' => 'PK-002', 'gambar' => 'gambar2.jpg', 'nomor_plat' => 'B 5678 EF', 'jenis_kendaraan' => 'Motor', 'nama_pemilik' => 'Siti Aminah',     'jam_masuk' => '2026-12-14 07:40:00', 'jam_keluar' => '2026-12-14 11:20:00'],
            ['id_parkir' => 'PK-003', 'gambar' => 'gambar3.jpg', 'nomor_plat' => 'A 9012 GH', 'jenis_kendaraan' => 'Truk',  'nama_pemilik' => 'Agus Prasetyo',   'jam_masuk' => '2026-12-14 06:30:00', 'jam_keluar' => null],
            ['id_parkir' => 'PK-004', 'gambar' => 'gambar4.jpg', 'nomor_plat' => 'D 3456 IJ', 'jenis_kendaraan' => 'Bus',   'nama_pemilik' => 'Dewi Lestari',    'jam_masuk' => '2026-12-13 15:00:00', 'jam_keluar' => '2026-12-13 18:45:00'],
            ['id_parkir' => 'PK-005', 'gambar' => 'gambar5.jpg', 'nomor_plat' => 'F 7890 KL', 'jenis_kendaraan' => 'Motor', 'nama_pemilik' => 'Rudi Hartono',     'jam_masuk' => '2026-12-14 08:10:00', 'jam_keluar' => null],
            ['id_parkir' => 'PK-006', 'gambar' => 'gambar7.jpg', 'nomor_plat' => 'B 2211 XY', 'jenis_kendaraan' => 'Mobil', 'nama_pemilik' => 'Putri Maharani', 'jam_masuk' => '2026-12-14 09:10:00', 'jam_keluar' => '2026-12-14 13:30:00'],
            ['id_parkir' => 'PK-007', 'gambar' => 'gambar6.jpg', 'nomor_plat' => 'T 1357 OP', 'jenis_kendaraan' => 'Motor', 'nama_pemilik' => 'Hendra Wijaya',   'jam_masuk' => '2026-12-14 10:25:00', 'jam_keluar' => null],
            ['id_parkir' => 'PK-008', 'gambar' => 'gambar8.jpg', 'nomor_plat' => 'B 8642 QR', 'jenis_kendaraan' => 'Mobil', 'nama_pemilik' => 'Nurul Hidayah',   'jam_masuk' => '2026-12-13 12:00:00', 'jam_keluar' => '2026-12-13 16:10:00'],
            ['id_parkir' => 'PK-009', 'gambar' => 'gambar9.jpg', 'nomor_plat' => 'E 9753 ST', 'jenis_kendaraan' => 'Truk',  'nama_pemilik' => 'Fajar Nugroho',   'jam_masuk' => '2026-12-14 09:50:00', 'jam_keluar' => null],
            ['id_parkir' => 'PK-010', 'gambar' => 'gambar10.jpg', 'nomor_plat' => 'A 2468 UV', 'jenis_kendaraan' => 'Motor',   'nama_pemilik' => 'Lina Marlina',    'jam_masuk' => '2026-12-13 14:30:00', 'jam_keluar' => '2026-12-13 17:55:00'],
        ];  

        foreach ($parkirs as $parkir) {
            // updateOrCreate: aman dijalankan berulang kali tanpa error duplikat
            Parkir::updateOrCreate(
                ['id_parkir' => $parkir['id_parkir']],
                $parkir + ['gambar' => null]
            );
        }
    }
}
