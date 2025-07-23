@extends('layouts.app')

@section('content')
    <h2>Tambah Karyawan Baru</h2>

    <form action="{{ route('karyawans.store') }}" method="POST">
        @csrf
        <div class="grid">
            <label for="nama_karyawan">
                Nama Karyawan
                <input type="text" name="nama_karyawan" placeholder="Nama Karyawan" required>
            </label>
            <label for="jabatan">
                Jabatan
                <input type="text" name="jabatan" placeholder="Jabatan" required>
            </label>
        </div>
        <button type="submit">Simpan</button>
        <a href="{{ route('karyawans.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection