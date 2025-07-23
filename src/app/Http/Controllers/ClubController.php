<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClubController extends Controller
{
    /**
     * Menampilkan daftar semua club.
     */
    public function index()
    {
        $clubs = Club::latest()->paginate(10);
        return view('clubs.index', compact('clubs'));
    }

    /**
     * Menampilkan form untuk membuat club baru.
     */
    public function create()
    {
        return view('clubs.create');
    }

    /**
     * Menyimpan club baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_club' => 'required|string|max:255',
            'nama_pemain' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);
        Club::create($validatedData);
        return redirect()->route('clubs.index')->with('success', 'Club berhasil ditambahkan.');
    }

    /**
     * Menampilkan form password atau data terdekripsi.
     */
    public function show(Request $request, Club $club)
    {
        if ($request->has('password')) {
            if (Hash::check($request->password, $club->password)) {
                return view('clubs.show-secure', compact('club'));
            } else {
                return back()->withErrors(['password' => 'Password yang Anda masukkan salah.']);
            }
        }
        return view('clubs.verify-password', compact('club'));
    }

    /**
     * Menampilkan form untuk mengedit club.
     */
    public function edit(Club $club)
    {
        return view('clubs.edit', compact('club'));
    }

    /**
     * Mengupdate data club di database.
     */
    public function update(Request $request, Club $club)
    {
        $validatedData = $request->validate([
            'nama_club' => 'required|string|max:255',
            'nama_pemain' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        }

        $club->update($validatedData);
        return redirect()->route('clubs.index')->with('success', 'Data club berhasil diperbarui.');
    }

    /**
     * Menghapus club dari database.
     */
    public function destroy(Club $club)
    {
        $club->delete();
        return redirect()->route('clubs.index')->with('success', 'Club berhasil dihapus.');
    }
}