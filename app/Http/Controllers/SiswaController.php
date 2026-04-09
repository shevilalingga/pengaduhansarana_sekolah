<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return Siswa::all();
    }

    public function adminIndex()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $siswas = Siswa::withCount('aspirasis')->orderBy('nis')->get();
        return view('admin.data-siswa', compact('siswas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:10|unique:siswas,nis',
            'kelas' => 'required|string|max:10',
        ]);

        return Siswa::create($data);
    }

    public function show(Siswa $siswa)
    {
        return $siswa->load('aspirasis');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => 'sometimes|string|max:10|unique:siswas,nis,' . $siswa->id,
            'kelas' => 'sometimes|string|max:10',
        ]);

        $siswa->update($data);

        if ($request->expectsJson()) {
            return $siswa;
        }

        return redirect()->route('admin.data-siswa')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('admin.data-siswa')->with('success', 'Data siswa berhasil dihapus!');
    }
}