@extends('layouts.app')

@section('content')

<a href="/siswa/create" class="btn btn-primary mb-3">
    Tambah Siswa
</a>

<table class="table table-bordered">

    <tr>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    @foreach($siswa as $s)

    <tr>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>

        <td>

            <a href="/siswa/{{ $s->id }}/edit"
               class="btn btn-warning">
               Edit
            </a>

            <form action="/siswa/{{ $s->id }}"
                  method="POST"
                  class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection