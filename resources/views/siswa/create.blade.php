@extends('layouts.app')

@section('content')

<form action="/siswa" method="POST">

    @csrf

    <div class="mb-3">
        <label>NIS</label>

        <input type="text"
               name="nis"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Siswa</label>

        <input type="text"
               name="nama"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Kelas</label>

        <input type="text"
               name="kelas"
               class="form-control">
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection