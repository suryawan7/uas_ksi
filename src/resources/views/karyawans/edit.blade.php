@extends('layouts.app')

@section('content')
    <h2>Edit Data Karyawan</h2>

    <form action="{{ route('karyawans.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid">
            <label for="nama_karyawan">
                Nama Karyawan
                <input type="text" name="nama_karyawan" value="{{ $karyawan->nama_karyawan }}" required>
            </label>
            <label for="jabatan">
                Jabatan
                <input type="text" name="jabatan" value="{{ $karyawan->jabatan }}" required>
            </label>
        </div>
        <button type="submit">Update</button>
        <a href="{{ route('karyawans.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection