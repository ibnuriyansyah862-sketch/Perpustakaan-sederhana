@extends('layouts.app')

@section('content')

<h3>Edit Buku</h3>

<form action="/buku/{{ $buku->id }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Buku</label>

        <input type="text"
               name="nama_buku"
               class="form-control"
               value="{{ $buku->nama_buku }}">

    </div>

    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Gambar Lama</label>
        <br>

        <img src="{{ asset('storage/' . $buku->gambar) }}"
             width="150">

    </div>

    <div class="mb-3">

        <label>Ganti Gambar</label>

        <input type="file"
               name="gambar"
               class="form-control">

    </div>

    <button class="btn btn-warning">
        Update
    </button>

</form>

@endsection