<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return Kategori::all();
    }

    public function adminIndex()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $kategoris = Kategori::withCount('aspirasis')->orderBy('ket_kategori')->get();
        return view('admin.kategori', compact('kategoris'));
    }

    public function store(Request $request)
    {
        // ... proses validasi atau simpan data ...
    
    Kategori::create([
        'ket_kategori' => $request->ket_kategori
    ]);

    // Mengembalikan halaman ke form sebelumnya dengan pesan sukses
    return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    
    // ATAU, jika kamu ingin mengarahkannya ke halaman tabel/daftar kategori:
    // return redirect()->route('nama_route_daftar_kategori')->with('success', 'Kategori berhasil ditambahkan!');
}

    public function show(Kategori $kategori)
    {
        return $kategori->load('aspirasis');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'ket_kategori' => 'required|string|max:50',
        ]);

        $kategori->update($data);

        if ($request->expectsJson()) {
            return $kategori;
        }

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}