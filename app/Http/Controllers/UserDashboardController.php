<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.home');
        }

        // Get current user's aspirasi
        $userId = auth()->id();
        $query = Aspirasi::where('user_id', $userId)->with(['siswa', 'kategori']);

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

        return view('user.dashboard', [
            'aspirasiCount' => Aspirasi::where('user_id', $userId)->count(),
            'pendingCount' => Aspirasi::where('user_id', $userId)->where('status', 'Menunggu')->count(),
            'inProgressCount' => Aspirasi::where('user_id', $userId)->where('status', 'Proses')->count(),
            'completedCount' => Aspirasi::where('user_id', $userId)->where('status', 'Selesai')->count(),
            'aspirasis' => $aspirasis,
            'menunggu' => Aspirasi::where('user_id', $userId)->where('status', 'Menunggu')->count(),
            'proses' => Aspirasi::where('user_id', $userId)->where('status', 'Proses')->count(),
            'selesai' => Aspirasi::where('user_id', $userId)->where('status', 'Selesai')->count(),
        ]);
    }

    public function historiAspirasi(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.home');
        }

        $userId = auth()->id();
        $aspirasis = Aspirasi::where('user_id', $userId)
            ->with(['siswa', 'kategori'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.histori-aspirasi', [
            'aspirasis' => $aspirasis,
            'total' => $aspirasis->count(),
        ]);
    }

    public function umpanBalik(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.home');
        }

        $userId = auth()->id();
        $aspirasis = Aspirasi::where('user_id', $userId)
            ->whereNotNull('feedback')
            ->with(['siswa', 'kategori'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('user.umpan-balik', [
            'aspirasis' => $aspirasis,
            'total' => $aspirasis->count(),
        ]);
    }

    public function progresPerbaikan(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.home');
        }

        $userId = auth()->id();
        $aspirasis = Aspirasi::where('user_id', $userId)
            ->with(['siswa', 'kategori'])
            ->orderBy('created_at', 'desc')
            ->get();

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

        return view('user.progres-perbaikan', [
            'aspirasis' => $aspirasis,
            'total' => $aspirasis->count(),
        ]);
    }
}