@extends('layouts.app')

@section('content')

<h3>Edit Siswa</h3>

<form action="/siswa/{{ $siswa->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>NIS</label>

        <input type="text"
               name="nis"
               class="form-control"
               value="{{ $siswa->nis }}">

    </div>

    <div class="mb-3">

        <label>Nama Siswa</label>

        <input type="text"
               name="nama_siswa"
               class="form-control"
               value="{{ $siswa->nama_siswa }}">

    </div>

    <div class="mb-3">

        <label>Kelas</label>

        <input type="text"
               name="kelas"
               class="form-control"
               value="{{ $siswa->kelas }}">

    </div>

    <button class="btn btn-warning">
        Update
    </button>

</form>

@endsection