@extends('layouts.app')

@section('content')
    <h2>Tambah Klub Baru</h2>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clubs.store') }}" method="POST">
        @csrf

        <div class="grid">
            <label for="nama_club">
                Nama Klub
                <input type="text" name="nama_club" value="{{ old('nama_club') }}" placeholder="Nama Klub" required>
            </label>

            <label for="nama_pemain">
                Nama Pemain
                <input type="text" name="nama_pemain" value="{{ old('nama_pemain') }}" placeholder="Nama Pemain" required>
            </label>
            <label for="password">
            Password Data
            <input type="password" name="password" required>
        </label>
        
        <label for="password_confirmation">
            Konfirmasi Password
            <input type="password" name="password_confirmation" required>
        </label>
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('clubs.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection
