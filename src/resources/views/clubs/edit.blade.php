@extends('layouts.app')

@section('content')
    <h2>Edit Data Klub</h2>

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

    <form action="{{ route('clubs.update', $club->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid">
            <label for="nama_club">
                Nama Klub
                <input type="text" name="nama_club" value="{{ old('nama_club', $club->nama_club) }}" placeholder="Nama Klub" required>
            </label>

            <label for="nama_pemain">
                Nama Pemain
                <input type="text" name="nama_pemain" value="{{ old('nama_pemain', $club->nama_pemain) }}" placeholder="Nama Pemain" required>
            </label>
            <label for="password">
            Password Baru (Kosongkan jika tidak ingin diubah)
            <input type="password" name="password">
        </label>
        
        <label for="password_confirmation">
            Konfirmasi Password Baru
            <input type="password" name="password_confirmation">
        </label>
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('clubs.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection
