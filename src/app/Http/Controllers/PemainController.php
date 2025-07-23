<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Club;
use Illuminate\Http\Request;

class PemainController extends Controller
{
    /**
     * Menampilkan daftar semua pemain.
     */
    public function index()
    {
        // Menggunakan with('club') untuk mengambil data relasi agar lebih efisien
        $pemains = Pemain::with('club')->latest()->paginate(10);
        return view('pemains.index', compact('pemains'));
    }

    /**
     * Menampilkan form untuk membuat pemain baru.
     */
    public function create()
    {
        $clubs = Club::all(); // Mengambil semua klub untuk pilihan dropdown
        return view('pemains.create', compact('clubs'));
    }

    /**
     * Menyimpan pemain baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'nama_pemain' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'info_kontrak_enkripsi' => 'required|string',
        ]);

        Pemain::create($request->validated());

        return redirect()->route('pemains.index')
                         ->with('success', 'Pemain berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit pemain.
     */
    public function edit(Pemain $pemain)
    {
        $clubs = Club::all(); // Juga butuh daftar klub untuk form edit
        return view('pemains.edit', compact('pemain', 'clubs'));
    }

    /**
     * Mengupdate data pemain di database.
     */
    public function update(Request $request, Pemain $pemain)
    {
$validatedData = $request->validate([
    'club_id' => 'required|exists:clubs,id',
    'nama_pemain' => 'required|string|max:255',
    'posisi' => 'required|string|max:255',
    'info_kontrak_enkripsi' => 'required|string',
]);
Pemain::create($validatedData);

        return redirect()->route('pemains.index')
                         ->with('success', 'Data pemain berhasil diperbarui.');
    }

    /**
     * Menghapus pemain dari database.
     */
    public function destroy(Pemain $pemain)
    {
        $pemain->delete();

        return redirect()->route('pemains.index')
                         ->with('success', 'Pemain berhasil dihapus.');
    }

    // --- METODE KUSTOM UNTUK DATA AMAN ---

    /**
     * Menampilkan form untuk memasukkan password.
     */
    public function showSecureForm(Pemain $pemain)
    {
        return view('pemains.verify-password', compact('pemain'));
    }

    /**
     * Memverifikasi password dan menampilkan data jika benar.
     */
    public function verifyPassword(Request $request, Pemain $pemain)
    {
$validatedData = $request->validate([
    'club_id' => 'required|exists:clubs,id',
    'nama_pemain' => 'required|string|max:255',
    'posisi' => 'required|string|max:255',
    'info_kontrak_enkripsi' => 'required|string',
]);
$pemain->update($validatedData);
        }

        // Jika password salah, kembalikan ke form dengan pesan error
        return back()->withErrors(['password' => 'Password yang Anda masukkan salah.']);
    }
}