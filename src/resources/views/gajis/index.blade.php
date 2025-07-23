@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Daftar Gaji Karyawan</h2>
        <a href="{{ route('gajis.create') }}" role="button">Tambah Data Gaji</a>
    </div>

    <figure>
        <table>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Karyawan</th>
                    <th scope="col">Detail Gaji</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gajis as $gaji)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $gaji->karyawan->nama_karyawan ?? 'N/A' }}</td>
                        <td>Data Terenkripsi</td>
                        <td>
                            <form action="{{ route('gajis.destroy', $gaji->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus data gaji ini?');">
                                <a href="{{ route('gajis.show-secure-form', $gaji->id) }}">Lihat Gaji</a>
                                <a href="{{ route('gajis.edit', $gaji->id) }}" style="margin-left: 1rem;">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="margin-left: 1rem; color: #d32f2f; background: none; border: none; padding: 0; font-size: inherit; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Tidak ada data gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection
