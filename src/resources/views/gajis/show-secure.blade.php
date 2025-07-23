@extends('layouts.app')

@section('content')
    <article>
        <header>
            <h2>Detail Gaji Aman: {{ $gaji->karyawan->nama_karyawan }}</h2>
        </header>
        <p><strong>Jabatan:</strong> {{ $gaji->karyawan->jabatan }}</p>
        <hr>
        <p><strong>Informasi Gaji (Terdekripsi):</strong></p>
        <blockquote>{{ $gaji->detail_gaji_enkripsi }}</blockquote>
        <footer>
            <a href="{{ route('gajis.index') }}" role="button">Kembali ke Daftar Gaji</a>
        </footer>
    </article>
@endsection
