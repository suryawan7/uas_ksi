@extends('layouts.app')

@section('content')
    <h2>Verifikasi Akses</h2>
    <p>Untuk melihat detail kontrak <strong>{{ $pemain->nama_pemain }}</strong>, silakan masukkan kata sandi.</p>

    <form action="{{ route('pemains.verify-password', $pemain->id) }}" method="POST">
        @csrf
        <label for="password">Password</label>
        <input type="password" name="password" required>
        @error('password')
            <small style="color: red;">{{ $message }}</small>
        @enderror
        
        <button type="submit">Lihat Data</button>
        <a href="{{ route('pemains.index') }}" role="button" class="secondary">Kembali</a>
    </form>
@endsection