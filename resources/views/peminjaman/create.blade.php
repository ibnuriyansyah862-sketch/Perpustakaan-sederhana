@extends('layouts.app')

@section('content')
<div class="container mt-5">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/peminjaman" method="POST">
        @csrf


        <div class="mb-3">
            <label>Kelas Siswa</label>
            <select name="siswa_kelas" class="form-control" required>
                <option value="">-- Pilih Kelas Siswa --</option>
                @foreach($siswa as $s)
                    <option value="{{ $s->id}}">{{ $s->kelas }}</option>
                @endforeach
             </select>
        </div>

        <div class="mb-3">
            <label>Siswa</label>
            <select name="siswa_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswa as $s)
                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Buku</label>
            <select name="buku_id" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b) <option value="{{ $b->id }}">
                            {{ $b->nama_buku }} {{ $b->gambar ? '(Ada Sampul Gambar)' : '(Tanpa Gambar)' }}
                            </option>
                    @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Meminjam</label>
            <input type="date" name="tanggal_meminjam" class="form-control" required>

            <label class="mt-2">Tanggal dikembalikan</label>
            <input type="date" name="tanggal_dikembalikan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="dipinjam" selected class="btn-btn warning">dipinjam</option>
                <option value="dikembalikan" class="btn-btn primary">dikembalikan</option>
                <option value="hilang" class="btn-btn danger">hilang</option>
            </select>
        </div>

        <button class="btn btn-primary">
            Simpan Peminjaman
        </button>
    </form>
</div>
@endsection