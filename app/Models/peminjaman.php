<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    // Nama tabel di database sesuai dengan file migration Anda
    protected $table = 'peminjamen'; 

    // Kolom yang diizinkan untuk menyimpan data (WAJIB ADA)
    protected $fillable = [
        'siswa_id',
        'buku_id',
        'tanggal_meminjam',
        'tanggal_dikembalikan',
        'status'
    ];

    // Relasi ke model Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Relasi ke model Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}