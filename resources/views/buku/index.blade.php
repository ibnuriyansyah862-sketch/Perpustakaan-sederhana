@extends('layouts.app')

@section('content')

<a href="/buku/create"
   class="btn btn-success mb-3">
   Tambah Buku
</a>

<table class="table table-bordered">

<tr>
    <th>Gambar</th>
    <th>Nama Buku</th>
</tr>

@foreach($buku as $buku)

<tr>

    <td>
        <img src="{{ asset('storage/' . $buku->gambar) }}"
             width="100">
    </td>

    <td>{{ $buku->nama_buku }}</td>

</tr>

@endforeach

</table>

@endsection