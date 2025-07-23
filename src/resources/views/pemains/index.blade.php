@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Daftar Pemain</h2>
        <a href="{{ route('pemains.create') }}" role="button">Tambah Pemain Baru</a>
    </div>

    <figure>
        <table>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Pemain</th>
                    <th scope="col">Posisi</th>
                    <th scope="col">Klub</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemains as $pemain)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $pemain->nama_pemain }}</td>
                        <td>{{ $pemain->posisi }}</td>
                        <td>{{ $pemain->club->nama_club ?? 'Tanpa Klub' }}</td>
                        <td>
                            <form action="{{ route('pemains.destroy', $pemain->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus pemain ini?');">
                                <a href="{{ route('pemains.show-secure-form', $pemain->id) }}">Lihat Kontrak</a>
                                <a href="{{ route('pemains.edit', $pemain->id) }}" style="margin-left: 1rem;">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="margin-left: 1rem; color: #d32f2f; background: none; border: none; padding: 0; font-size: inherit; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Tidak ada data pemain.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection