@extends('layouts.app')

@section('content')

<div class="row">

    <!-- DATA SISWA -->
    <div class="col-md-6">

        <div class="card">

            <div class="card-header bg-primary text-white">
                Data Siswa
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                    </tr>

                    @foreach($siswa as $s)

                    <tr>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>
                    </tr>

                    @endforeach

                </table>

            </div>

        </div>

    </div>

    <!-- DATA BUKU -->
    <div class="col-md-6">

        <div class="card">

            <div class="card-header bg-success text-white">
                Data Buku
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Gambar</th>
                        <th>Nama Buku</th>
                    </tr>

                    @foreach($buku as $b)

                    <tr>

                        <td>

                            <img src="{{ asset('storage/' . $b->gambar) }}"
                                 width="80">

                        </td>

                        <td>{{ $b->nama_buku }}</td>

                    </tr>

                    @endforeach

                </table>

            </div>

        </div>

    </div>

</div>

<!-- BUTTON PEMINJAMAN -->
<div class="mt-4 text-center">

    <a href="{{ route('peminjaman.create')}}"
       class="btn btn-warning btn-lg">

        Ke Halaman Peminjaman

    </a>

</div>

@endsection