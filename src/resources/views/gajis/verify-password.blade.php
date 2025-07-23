@extends('layouts.app')

@section('content')
    <h2>Verifikasi Akses</h2>
    <p>Untuk melihat detail gaji <strong>{{ $gaji->karyawan->nama_karyawan }}</strong>, silakan masukkan kata sandi.</p>

    <form action="{{ route('gajis.verify-password', $gaji->id) }}" method="POST">
        @csrf
        <label for="password">Password</label>
        <input type="password" name="password" required>
        @error('password')
            <small style="color: red;">{{ $message }}</small>
        @enderror
        
        <button type="submit">Lihat Data</button>
        <a href="{{ route('gajis.index') }}" role="button" class="secondary">Kembali</a>
    </form>
@endsection
