<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return Aspirasi::with(['siswa', 'kategori', 'user'])->get();
        }
        return Aspirasi::where('user_id', auth()->id())->with(['siswa', 'kategori'])->get();
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nis')->get();
        $kategoris = Kategori::orderBy('ket_kategori')->get();
        return view('aspirasi.create', compact('siswas', 'kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|string|max:100',
            'keterangan' => 'required|string|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['user_id'] = auth()->id();

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/aspirasis'), $filename);
            $data['gambar'] = $filename;
        }

        $aspirasi = Aspirasi::create($data);

        return redirect()->route('aspirasis.show', $aspirasi)->with('success', 'Aspirasi berhasil dibuat!');
    }

    public function show(Aspirasi $aspirasi)
    {
        // Authorization check
        if (!auth()->user()->isAdmin() && $aspirasi->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke aspirasi ini.');
        }

        return view('aspirasi.show', compact('aspirasi'));
    }

    public function edit(Aspirasi $aspirasi)
    {
        // Only user who created can edit, and only if status is Menunggu
        if (!auth()->user()->isAdmin() && ($aspirasi->user_id !== auth()->id() || $aspirasi->status !== 'Menunggu')) {
            abort(403, 'Aspirasi hanya bisa diubah jika status masih Menunggu.');
        }

        $siswas = Siswa::orderBy('nis')->get();
        $kategoris = Kategori::orderBy('ket_kategori')->get();

        return view('aspirasi.edit', compact('aspirasi', 'siswas', 'kategoris'));
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        // Authorization check
        $isAdmin = auth()->user()->isAdmin();
        
        if (!$isAdmin && $aspirasi->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah aspirasi ini.');
        }

        if (!$isAdmin && $aspirasi->status !== 'Menunggu') {
            abort(403, 'Aspirasi hanya bisa diubah jika status masih Menunggu.');
        }

        if ($isAdmin) {
            // Admin bisa update status dan feedback
            $data = $request->validate([
                'status' => 'sometimes|in:Menunggu,Proses,Selesai',
                'feedback' => 'nullable|string|max:500',
            ]);
        } else {
            // User hanya bisa update lokasi dan keterangan jika status Menunggu
            $data = $request->validate([
                'lokasi' => 'sometimes|string|max:100',
                'keterangan' => 'sometimes|string|max:500',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Handle file upload for user
            if ($request->hasFile('gambar')) {
                // Delete old image if exists
                if ($aspirasi->gambar && file_exists(public_path('uploads/aspirasis/' . $aspirasi->gambar))) {
                    unlink(public_path('uploads/aspirasis/' . $aspirasi->gambar));
                }

                $file = $request->file('gambar');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/aspirasis'), $filename);
                $data['gambar'] = $filename;
            }
        }

        $aspirasi->update($data);

        // Redirect based on user type and request origin
        if ($isAdmin && isset($data['status'])) {
            return redirect()->route('admin.laporan-aspirasi')->with('success', 'Status aspirasi berhasil diperbarui!');
        }

        return redirect()->route('aspirasis.show', $aspirasi)->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function destroy(Aspirasi $aspirasi)
    {
        // Only user who created can delete, and only if status is Menunggu
        if (!auth()->user()->isAdmin() && ($aspirasi->user_id !== auth()->id() || $aspirasi->status !== 'Menunggu')) {
            abort(403, 'Aspirasi hanya bisa dihapus jika status masih Menunggu.');
        }

        $aspirasi->delete();

        return redirect()->route('dashboard')->with('success', 'Aspirasi berhasil dihapus!');
    }

    public function updateFeedback(Request $request, Aspirasi $aspirasi)
    {
        // Only admin can update feedback
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat memberikan umpan balik.');
        }

        $request->validate([
            'feedback' => 'nullable|string|max:500',
        ]);

        $aspirasi->update([
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('admin.feedback')->with('success', 'Umpan balik berhasil disimpan!');
    }
}