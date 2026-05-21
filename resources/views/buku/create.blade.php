@extends('layouts.app')

@section('content')

<form action="/buku"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Nama Buku</label>

        <input type="text"
               name="nama_buku"
               class="form-control">

    </div>


    <div class="mb-3">

        <label>Gambar</label>

        <input type="file"
               name="gambar"
               class="form-control">

    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection