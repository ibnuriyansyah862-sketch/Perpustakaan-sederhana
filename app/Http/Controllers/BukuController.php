<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required',
            'gambar' => 'required|image'
        ]);

        $path = $request->file('gambar')
            ->store('gambar', 'public');

        Buku::create([
            'nama_buku' => $request->nama_buku,
            'gambar' => $path
        ]);

        return redirect()->route('buku.index');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request,string $id)
    {
        $buku = Buku::findOrFail($id);

        $data = [
            'nama_buku' => $request->nama_buku,
        ];

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')
                ->store('gambar', 'public');

            $data['gambar'] = $path;
        }

        $buku->update($data);

        return redirect()->route('buku.index');
    }

    public function destroy(string $id)
    {
        Buku::destroy($id);

        return redirect()->route('buku.index');
    }
}
