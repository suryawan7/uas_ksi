@extends('layouts.app')

@section('content')
    <h2>Edit Data Gaji</h2>

    <form action="{{ route('gajis.update', $gaji->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="karyawan_id">Karyawan</label>
        <select name="karyawan_id" id="karyawan_id" required>
            @foreach ($karyawans as $karyawan)
                <option value="{{ $karyawan->id }}" @if($gaji->karyawan_id == $karyawan->id) selected @endif>{{ $karyawan->nama_karyawan }}</option>
            @endforeach
        </select>

        <label for="detail_gaji_enkripsi">Informasi Gaji (Rahasia)</label>
        <textarea name="detail_gaji_enkripsi">{{ $gaji->detail_gaji_enkripsi }}</textarea>
        
        <label for="password">Password Baru (Kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password">
        
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation">

        <button type="submit">Update</button>
        <a href="{{ route('gajis.index') }}" role="button" class="secondary">Batal</a>
    </form>
@endsection
