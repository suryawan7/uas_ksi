@extends('layouts.app')

@section('content')
    <h2>Edit Data Pemain</h2>

    <form action="{{ route('pemains.update', $pemain->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="club_id">Klub</label>
        <select name="club_id" id="club_id" required>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" @if($pemain->club_id == $club->id) selected @endif>{{ $club->nama_club }}</option>
            @endforeach
        </select>

        <label for="nama_pemain">Nama Pemain</label>
        <input type="text" name="nama_pemain" value="{{ $pemain->nama_pemain }}" required>

        <label for="posisi">Posisi</label>
        <input type="text" name="posisi" value="{{ $pemain->posisi }}" required>
        
        <label for="info_kontrak_enkripsi">Informasi Kontrak (Rahasia)</label>
        <textarea name="info_kontrak_enkripsi">{{ $pemain->info_kontrak_enkripsi }}</textarea>

        <button type="submit">Update</button>
        <a href="{{ route('pemains.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection