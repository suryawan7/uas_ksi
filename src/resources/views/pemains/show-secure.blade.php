@extends('layouts.app')

@section('content')
    <article>
        <header>
            <h2>Detail Kontrak Aman: {{ $pemain->nama_pemain }}</h2>
        </header>
        <p><strong>Klub:</strong> {{ $pemain->club->nama_club }}</p>
        <p><strong>Posisi:</strong> {{ $pemain->posisi }}</p>
        <hr>
        <p><strong>Informasi Kontrak (Terdekripsi):</strong></p>
        <blockquote>{{ $pemain->info_kontrak_enkripsi }}</blockquote>
        <footer>
            <a href="{{ route('pemains.index') }}" role="button">Kembali ke Daftar Pemain</a>
        </footer>
    </article>
@endsection