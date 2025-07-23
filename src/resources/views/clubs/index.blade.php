@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Daftar Klub</h2>
        <a href="{{ route('clubs.create') }}" role="button">Tambah Klub Baru</a>
    </div>

    <figure>
        <table>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Klub</th>
                    <th scope="col">Nama Pemain</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clubs as $club)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $club->nama_club }}</td>
                        <td>Data Terenkripsi</td>
                        <td>
                            <form action="{{ route('clubs.destroy', $club->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus klub ini?');">
                                <a href="{{ route('clubs.show', $club->id) }}">Lihat Detail Pemain</a>
                                <a href="{{ route('clubs.edit', $club->id) }}" style="margin-left: 1rem;">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="margin-left: 1rem; color: #d32f2f; background: none; border: none; padding: 0; font-size: inherit; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Tidak ada data klub.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection