<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parkir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ParkirController extends Controller
{
    private const JENIS = ['Motor', 'Mobil', 'Truk', 'Bus'];

    /**
     * Daftar data parkir (DataTables).
     */
    public function index()
    {
        $parkirs = Parkir::latest()->get();

        return view('admin.parkir.index', compact('parkirs'));
    }

    /**
     * Form tambah data.
     */
    public function create()
    {
        return view('admin.parkir.create', [
            'jenisList' => self::JENIS,
            'kodeBaru'  => $this->kodeBerikutnya(),
        ]);
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data['nomor_plat'] = strtoupper($data['nomor_plat']);
        $data['gambar']     = $this->simpanGambar($request);

        Parkir::create($data);

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil ditambahkan!');
    }

    /**
     * Form edit data.
     */
    public function edit(Parkir $parkir)
    {
        return view('admin.parkir.edit', [
            'parkir'    => $parkir,
            'jenisList' => self::JENIS,
        ]);
    }

    /**
     * Perbarui data.
     */
    public function update(Request $request, Parkir $parkir)
    {
        $data = $request->validate($this->rules($parkir), $this->messages());

        $data['nomor_plat'] = strtoupper($data['nomor_plat']);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($parkir->gambar);
            $data['gambar'] = $this->simpanGambar($request);
        } else {
            unset($data['gambar']); // pertahankan gambar lama
        }

        $parkir->update($data);

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil diperbarui!');
    }

    /**
     * Hapus data.
     */
    public function destroy(Parkir $parkir)
    {
        $this->hapusGambar($parkir->gambar);
        $parkir->delete();

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil dihapus!');
    }

    /**
     * Export laporan PDF (lengkap dengan gambar).
     */
    public function cetakPdf()
    {
        $parkirs = Parkir::orderBy('id_parkir')->get();

        $pdf = Pdf::loadView('admin.parkir.pdf', compact('parkirs'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-parkir.pdf');
    }

    /* ------------------------------------------------------------------ */

    private function rules(?Parkir $parkir = null): array
    {
        return [
            'id_parkir'       => ['required', 'string', 'max:20', Rule::unique('parkirs', 'id_parkir')->ignore($parkir?->id)],
            'nomor_plat'      => ['required', 'string', 'max:15', 'regex:/^[A-Za-z]{1,2}\s?\d{1,4}\s?[A-Za-z]{0,3}$/'],
            'jenis_kendaraan' => ['required', Rule::in(self::JENIS)],
            'nama_pemilik'    => ['required', 'string', 'max:100'],
            'jam_masuk'       => ['required', 'date'],
            'jam_keluar'      => ['nullable', 'date', 'after_or_equal:jam_masuk'],
            'gambar'          => [$parkir ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'id_parkir.required'          => 'ID Parkir wajib diisi.',
            'id_parkir.unique'            => 'ID Parkir sudah dipakai.',
            'nomor_plat.required'         => 'Nomor plat wajib diisi.',
            'nomor_plat.regex'            => 'Format nomor plat tidak valid (contoh: B 1234 CD).',
            'jenis_kendaraan.required'    => 'Jenis kendaraan wajib dipilih.',
            'jenis_kendaraan.in'          => 'Jenis kendaraan tidak valid.',
            'nama_pemilik.required'       => 'Nama pemilik wajib diisi.',
            'jam_masuk.required'          => 'Jam masuk wajib diisi.',
            'jam_masuk.date'              => 'Jam masuk tidak valid.',
            'jam_keluar.date'             => 'Jam keluar tidak valid.',
            'jam_keluar.after_or_equal'   => 'Jam keluar tidak boleh lebih awal dari jam masuk.',
            'gambar.required'             => 'Gambar wajib diunggah.',
            'gambar.image'                => 'File harus berupa gambar.',
            'gambar.mimes'                => 'Gambar harus berformat jpeg, jpg, atau png.',
            'gambar.max'                  => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /** Simpan file gambar ke public/images dan kembalikan nama filenya. */
    private function simpanGambar(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $file = $request->file('gambar');
        $nama = 'parkir_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $nama);

        return $nama;
    }

    /** Hapus file gambar hasil upload (gambar seeder bawaan tidak ikut dihapus). */
    private function hapusGambar(?string $nama): void
    {
        if ($nama && str_starts_with($nama, 'parkir_') && File::exists(public_path('images/' . $nama))) {
            File::delete(public_path('images/' . $nama));
        }
    }

    /** Hasilkan kode ID Parkir berikutnya, contoh: PK-011. */
    private function kodeBerikutnya(): string
    {
        $angka = Parkir::pluck('id_parkir')
            ->map(fn ($kode) => (int) preg_replace('/\D/', '', $kode))
            ->max() ?? 0;

        return 'PK-' . str_pad($angka + 1, 3, '0', STR_PAD_LEFT);
    }
}
