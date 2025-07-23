@extends('layouts.app')

@section('content')
    <article>
        <header>
            <h2>Detail Klub: {{ $club->nama_club }}</h2>
        </header>
        <p><strong>Kota Asal:</strong> {{ $club->kota_asal }}</p>

        <hr>

        <h4>Daftar Pemain di Klub Ini</h4>
        @if($club->pemains->isNotEmpty())
            <ul>
                @foreach ($club->pemains as $pemain)
                    <li>{{ $pemain->nama_pemain }} ({{ $pemain->posisi }})</li>
                @endforeach
            </ul>
        @else
            <p>Belum ada pemain yang terdaftar di klub ini.</p>
        @endif
        
        <footer>
            <a href="{{ route('clubs.index') }}" role="button" class="secondary">Kembali ke Daftar Klub</a>
        </footer>
    </article>
@endsection