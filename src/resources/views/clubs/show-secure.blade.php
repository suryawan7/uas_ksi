@extends('layouts.app')

@section('content')
    <article>
        <header>
            <h2>Detail Pemain Aman: {{ $club->nama_club }}</h2>
        </header>
        <hr>
        <p><strong>Nama Pemain (Terdekripsi):</strong></p>
        <blockquote>{{ $club->nama_pemain }}</blockquote>
        <footer>
            <a href="{{ route('clubs.index') }}" role="button">Kembali ke Daftar Klub</a>
        </footer>
    </article>
@endsection