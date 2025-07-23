@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Daftar Karyawan</h2>
        <a href="{{ route('karyawans.create') }}" role="button">Tambah Karyawan Baru</a>
    </div>

    <figure>
        <table>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Karyawan</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($karyawans as $karyawan)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $karyawan->nama_karyawan }}</td>
                        <td>{{ $karyawan->jabatan }}</td>
                        <td>
                            <form action="{{ route('karyawans.destroy', $karyawan->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus karyawan ini?');">
                                <a href="{{ route('karyawans.edit', $karyawan->id) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="margin-left: 1rem; color: #d32f2f; background: none; border: none; padding: 0; font-size: inherit; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Tidak ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection