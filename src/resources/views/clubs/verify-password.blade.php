@extends('layouts.app')

@section('content')
    <h2>Verifikasi Akses Pemain</h2>
    <p>Untuk melihat nama pemain di klub <strong>{{ $club->nama_club }}</strong>, silakan masukkan kata sandi.</p>

    <form action="{{ route('clubs.show', $club->id) }}" method="GET">
        <label for="password">Password</label>
        <input type="password" name="password" required>
        @error('password')
            <small style="color: red;">{{ $message }}</small>
        @enderror
        
        <button type="submit">Lihat Data</button>
        <a href="{{ route('clubs.index') }}" role="button" class="secondary">Kembali</a>
    </form>
@endsection