@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Peminjaman Buku</h3>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Siswa</th>
                <th>Kelas</th>
                <th style="width: 100px;">Sampul Buku</th> <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th style="width: 120px;" class="text-center">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $p)
            <tr>
                
                <td>{{ $p->siswa ? $p->siswa->nama : 'Data Siswa Dihapus' }}</td>

                <td>{{ $p->siswa ? $p->siswa->kelas : 'Data Kelas Siswa Dihapus' }}</td>
                
                <td class="text-center">
                    @if($p->buku && $p->buku->gambar)
                        <img src="{{ asset('storage/' . $p->buku->gambar) }}" alt="Sampul" style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                    @else
                        <span class="text-muted" style="font-size: 12px;">No Image</span>
                    @endif
                </td>

                <td>{{ $p->buku ? $p->buku->nama_buku : 'Data Buku Dihapus' }}</td>
                <td>{{ $p->tanggal_meminjam }}</td>
                <td>{{ $p->tanggal_dikembalikan }}</td>
                <td>
                    @if($p->status == 'dipinjam')
                        <span class="badge bg-warning text-dark">{{ $p->status }}</span>
                    @elseif($p->status == 'dikembalikan')
                        <span class="badge bg-success">{{ $p->status }}</span>
                    @else
                        <span class="badge bg-danger">{{ $p->status }}</span>
                    @endif
                </td>
                <td class="text-center">
                <form action="{{ url('/peminjaman/' . $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data peminjaman ini?')">
                        @csrf
                        @method('DELETE') <button type="submit" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection