<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\siswa;
use App\Models\peminjaman;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with([
            'siswa',
            'buku'
        ])->get();

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::all();
        $buku = Buku::all();

        return view('peminjaman.create', compact('buku', 'siswa')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'=>'required|exists:siswas,id',
            'siswa_kelas'=>'required|exists:siswa,kelas',
            'buku_id'=> 'required|exists:bukus,id',
            'tanggal_meminjam'=>'required|date',
            'tanggal_dikembalikan'=>'required|date',
            'status'=>'required|in:dipinjam,dikembalikan,hilang'
        ]);

        Peminjaman::create([
            
            'siswa_id'=>$request->siswa_id,
            'siswa_kelas'=>$request->siswa_kelas,
            'buku_id'=>$request->buku_id,
            'tanggal_meminjam'=>$request->tanggal_meminjam,   
            'tanggal_dikembalikan'=>$request->tanggal_dikembalikan,
            'status'=>$request->status
        ]);

        return redirect()->route('peminjaman.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
   $data = \App\Models\peminjaman::findOrFail($id);

    $data->delete();
    return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
