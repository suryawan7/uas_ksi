<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gajis = Gaji::with('karyawan')->latest()->paginate(10);
        return view('gajis.index', compact('gajis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $karyawans = Karyawan::all();
        return view('gajis.create', compact('karyawans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'detail_gaji_enkripsi' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Gaji::create($validatedData);

        return redirect()->route('gajis.index')
                         ->with('success', 'Data gaji berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gaji $gaji)
    {
        $karyawans = Karyawan::all();
        return view('gajis.edit', compact('gaji', 'karyawans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gaji $gaji)
    {
        $validatedData = $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'detail_gaji_enkripsi' => 'required|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        
        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        }

        $gaji->update($validatedData);

        return redirect()->route('gajis.index')
                         ->with('success', 'Data gaji berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gaji $gaji)
    {
        $gaji->delete();

        return redirect()->route('gajis.index')
                         ->with('success', 'Data gaji berhasil dihapus.');
    }

    // --- METODE KUSTOM UNTUK DATA AMAN ---

    /**
     * Menampilkan form untuk memasukkan password.
     */
    public function showSecureForm(Gaji $gaji)
    {
        return view('gajis.verify-password', compact('gaji'));
    }

    /**
     * Memverifikasi password dan menampilkan data jika benar.
     */
    public function verifyPassword(Request $request, Gaji $gaji)
    {
        $request->validate(['password' => 'required']);

        if (Hash::check($request->password, $gaji->password)) {
            return view('gajis.show-secure', compact('gaji'));
        }

        return back()->withErrors(['password' => 'Password yang Anda masukkan salah.']);
    }
}
