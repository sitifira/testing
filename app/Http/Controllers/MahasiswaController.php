<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola data mahasiswa.
 *
 * Controller ini menerima request dari user, memproses data mahasiswa,
 * berinteraksi dengan model Mahasiswa dan Prodi, lalu mengirimkan hasilnya
 * ke view yang sesuai untuk ditampilkan atau diproses lebih lanjut.
 */
class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa beserta fitur pencarian dan filter.
     */
    public function index(Request $request)
    {
        // Membuat query dasar dan memuat relasi prodi
        $query = Mahasiswa::query()->with('prodi');

        // Filter pencarian berdasarkan nama atau NIM
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan status mahasiswa
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan program studi
        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }

        // Filter berdasarkan angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // Mengambil data mahasiswa dengan pagination dan mempertahankan query string
        $mahasiswas = $query->orderBy('nama')->paginate(10)->withQueryString();
        $prodis = Prodi::orderBy('nama_prodi')->get();

        return view('mahasiswa.index', compact('mahasiswas', 'prodis'));
    }

    /**
     * Menampilkan form untuk menambahkan data mahasiswa baru.
     */
    public function create()
    {
        $prodis = Prodi::orderBy('nama_prodi')->get();

        return view('mahasiswa.create', compact('prodis'));
    }

    /**
     * Menyimpan data mahasiswa baru ke database.
     */
    public function store(StoreMahasiswaRequest $request)
    {
        $data = $request->validated();

        // Jika ada file foto yang diupload, simpan ke storage publik
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-mahasiswa', 'public');
        }

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu data mahasiswa tertentu.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('prodi');

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Menampilkan form edit untuk data mahasiswa yang dipilih.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::orderBy('nama_prodi')->get();

        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    /**
     * Memperbarui data mahasiswa yang sudah ada.
     */
    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validated();

        // Jika ada foto baru, hapus foto lama lalu simpan foto yang baru
        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-mahasiswa', 'public');
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Menghapus data mahasiswa beserta data nilai terkait dan foto.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        // Hapus data nilai mahasiswa sebelum menghapus data mahasiswa
        $mahasiswa->nilais()->delete();
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
