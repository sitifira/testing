<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data program studi.
 *
 * Controller ini bertanggung jawab atas proses CRUD program studi,
 * mulai dari menampilkan daftar, form input, penyimpanan data,
 * hingga pembaruan dan penghapusan data.
 */
class ProdiController extends Controller
{
    /**
     * Menampilkan daftar program studi beserta jumlah mahasiswanya.
     * Method ini digunakan untuk halaman index program studi.
     */
    public function index()
    {
        $prodis = Prodi::withCount('mahasiswas')
            ->orderBy('nama_prodi')
            ->paginate(10);

        return view('prodi.index', compact('prodis'));
    }

    /**
     * Menampilkan form untuk menambahkan program studi baru.
     */
    public function create()
    {
        return view('prodi.create');
    }

    /**
     * Menyimpan program studi baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input sebelum data disimpan
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodis,kode_prodi',
            'nama_prodi' => 'required|string|max:100',
            'jenjang'    => 'required|in:D3,S1,S2,S3',
            'status'     => 'required|in:aktif,nonaktif',
        ], [
            'kode_prodi.required' => 'Kode prodi wajib diisi.',
            'kode_prodi.unique'   => 'Kode prodi sudah digunakan.',
            'nama_prodi.required' => 'Nama program studi wajib diisi.',
            'jenjang.in'          => 'Jenjang harus D3, S1, S2, atau S3.',
        ]);

        Prodi::create($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu program studi beserta daftar mahasiswanya.
     */
    public function show(Prodi $prodi)
    {
        // Memuat data mahasiswa yang terkait dengan prodi ini
        $mahasiswas = $prodi->mahasiswas()
            ->orderBy('nama')
            ->paginate(10);

        return view('prodi.show', compact('prodi', 'mahasiswas'));
    }

    /**
     * Menampilkan form edit untuk program studi tertentu.
     */
    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    /**
     * Memperbarui data program studi yang sudah ada.
     */
    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodis,kode_prodi,' . $prodi->getKey(),
            'nama_prodi' => 'required|string|max:100',
            'jenjang'    => 'required|in:D3,S1,S2,S3',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $prodi->update($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Program studi berhasil diperbarui!');
    }

    /**
     * Menghapus program studi jika tidak ada mahasiswa yang masih terhubung.
     */
    public function destroy(Prodi $prodi)
    {
        // Cegah hapus jika masih ada mahasiswa terdaftar
        if ($prodi->mahasiswas()->count() > 0) {
            return redirect()
                ->route('prodi.index')
                ->with('error', 'Prodi tidak bisa dihapus karena masih memiliki mahasiswa!');
        }

        $prodi->delete();

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Program studi berhasil dihapus!');
    }
}
