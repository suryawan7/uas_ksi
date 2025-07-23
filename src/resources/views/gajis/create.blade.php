@extends('layouts.app')

@section('content')
    <h2>Tambah Data Gaji Baru</h2>

    <form action="{{ route('gajis.store') }}" method="POST">
        @csrf
        <label for="karyawan_id">Karyawan</label>
        <select name="karyawan_id" id="karyawan_id" required>
            <option value="">Pilih Karyawan</option>
            @foreach ($karyawans as $karyawan)
                <option value="{{ $karyawan->id }}">{{ $karyawan->nama_karyawan }}</option>
            @endforeach
        </select>

        <label for="detail_gaji_enkripsi">Informasi Gaji (Rahasia)</label>
        <textarea name="detail_gaji_enkripsi" placeholder="Contoh: Gaji Pokok 10 Juta, Tunjangan 2 Juta"></textarea>
        
        <label for="password">Password Data</label>
        <input type="password" name="password" required>
        
        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Simpan</button>
        <a href="{{ route('gajis.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection
