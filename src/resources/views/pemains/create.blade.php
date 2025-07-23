@extends('layouts.app')

@section('content')
    <h2>Tambah Pemain Baru</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemains.store') }}" method="POST">
        @csrf
        <label for="club_id">Klub</label>
        <select name="club_id" id="club_id" required>
            <option value="">Pilih Klub</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}">{{ $club->nama_club }}</option>
            @endforeach
        </select>

        <label for="nama_pemain">Nama Pemain</label>
        <input type="text" name="nama_pemain" placeholder="Nama Pemain" required>

        <label for="posisi">Posisi</label>
        <input type="text" name="posisi" placeholder="Posisi" required>

        <label for="info_kontrak_enkripsi">Informasi Kontrak (Rahasia)</label>
        <textarea name="info_kontrak_enkripsi" placeholder="Contoh: Gaji 1 Miliar/musim"></textarea>

        <button type="submit">Simpan</button>
        <a href="{{ route('pemains.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection