<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $query = Aspirasi::with(['siswa', 'kategori']);

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('month')) {
            $month = Carbon::parse($request->month . '-01');
            $query->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year);
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirasis = $query->orderBy('created_at', 'desc')->get();
        
        // Calculate progress for each aspirasi
        $aspirasis = $aspirasis->map(function($aspirasi) {
            $progress = 0;
            if ($aspirasi->status === 'Menunggu') {
                $progress = 25;
            } elseif ($aspirasi->status === 'Proses') {
                $progress = 50;
            } elseif ($aspirasi->status === 'Selesai') {
                $progress = 100;
            }
            $aspirasi->progress = $progress;
            return $aspirasi;
        });

        return view('admin.dashboard', [
            'aspirasiCount' => Aspirasi::count(),
            'pendingCount' => Aspirasi::where('status', 'Menunggu')->count(),
            'inProgressCount' => Aspirasi::where('status', 'Proses')->count(),
            'completedCount' => Aspirasi::where('status', 'Selesai')->count(),
            'siswaCount' => Siswa::count(),
            'kategoriCount' => Kategori::count(),
            'aspirasis' => $aspirasis,
            'siswas' => Siswa::orderBy('nis')->get(),
            'kategoris' => Kategori::orderBy('ket_kategori')->get(),
            'filters' => $request->only(['date', 'month', 'siswa_id', 'kategori_id', 'status']),
        ]);
    }

    public function laporanAspirasi(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $query = Aspirasi::with(['siswa', 'kategori']);

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('month')) {
            $month = Carbon::parse($request->month . '-01');
            $query->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year);
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirasis = $query->orderBy('created_at', 'desc')->get();
        
        // Calculate progress for each aspirasi
        $aspirasis = $aspirasis->map(function($aspirasi) {
            $progress = 0;
            if ($aspirasi->status === 'Menunggu') {
                $progress = 25;
            } elseif ($aspirasi->status === 'Proses') {
                $progress = 50;
            } elseif ($aspirasi->status === 'Selesai') {
                $progress = 100;
            }
            $aspirasi->progress = $progress;
            return $aspirasi;
        });

        return view('admin.laporan-aspirasi', [
            'pendingCount' => Aspirasi::where('status', 'Menunggu')->count(),
            'inProgressCount' => Aspirasi::where('status', 'Proses')->count(),
            'completedCount' => Aspirasi::where('status', 'Selesai')->count(),
            'aspirasis' => $aspirasis,
            'siswas' => Siswa::orderBy('nis')->get(),
            'kategoris' => Kategori::orderBy('ket_kategori')->get(),
            'filters' => $request->only(['date', 'month', 'siswa_id', 'kategori_id', 'status']),
        ]);
    }

    public function feedback(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        // Get all aspirasi yang memerlukan feedback (status Menunggu atau Proses)
        $aspirasis = Aspirasi::with(['siswa', 'kategori'])
            ->whereIn('status', ['Menunggu', 'Proses'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.feedback', [
            'aspirasis' => $aspirasis,
        ]);
    }
}