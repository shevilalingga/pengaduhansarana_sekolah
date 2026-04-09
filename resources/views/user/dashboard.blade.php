@extends('layouts.admin-layout')

@section('title', 'Dashboard Pengguna')

@section('content')

    <h1 style="margin-bottom:28px; color:#2c3e50; font-size:2rem;">📊 Dashboard Saya</h1>

    <!-- Statistics Cards -->
    <div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:28px;">
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd; box-shadow:0 2px 4px rgba(0,0,0,0.08);">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">📊 Total Aspirasi</div>
            <div style="font-size:2.5rem; font-weight:700; color:#3498db;">{{ $aspirasiCount }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd; box-shadow:0 2px 4px rgba(0,0,0,0.08);">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">⏳ Menunggu</div>
            <div style="font-size:2.5rem; font-weight:700; color:#f39c12;">{{ $menunggu }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd; box-shadow:0 2px 4px rgba(0,0,0,0.08);">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">⚙️ Proses</div>
            <div style="font-size:2.5rem; font-weight:700; color:#3498db;">{{ $proses }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd; box-shadow:0 2px 4px rgba(0,0,0,0.08);">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">✅ Selesai</div>
            <div style="font-size:2.5rem; font-weight:700; color:#27ae60;">{{ $selesai }}</div>
        </div>
    </div>

    @if (session('success'))
        <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div style="text-align:right; margin-bottom:20px;">
        <a href="{{ route('aspirasis.create') }}" style="background:#27ae60; color:white; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.95rem; display:inline-block;">
            ➕ Buat Aspirasi Baru
        </a>
    </div>

    <!-- Status Ringkasan Section -->
    <div class="dashboard-section">
        <h2 style="color:#2c3e50; margin-bottom:20px;">📈 Ringkasan Status</h2>
        <div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));">
            <div style="padding:20px; border-radius:6px; background:#fff9e6; border-left:4px solid #f39c12;">
                <h4 style="margin:0 0 12px 0; color:#333;">⏳ Aspirasi Menunggu</h4>
                <div style="font-size:2rem; font-weight:700; color:#f39c12;">{{ $menunggu }}</div>
                <p style="margin:6px 0 0 0; font-size:0.85rem; color:#666;">Aspirasi yang belum ditangani</p>
                <a href="{{ route('user.aspirasi-histori') }}" style="margin-top:8px; display:inline-block; color:#f39c12; text-decoration:none; font-weight:600; font-size:0.85rem;">Lihat selengkapnya →</a>
            </div>
            <div style="padding:20px; border-radius:6px; background:#e3f2fd; border-left:4px solid #3498db;">
                <h4 style="margin:0 0 12px 0; color:#333;">⚙️ Aspirasi Proses</h4>
                <div style="font-size:2rem; font-weight:700; color:#3498db;">{{ $proses }}</div>
                <p style="margin:6px 0 0 0; font-size:0.85rem; color:#666;">Aspirasi sedang ditangani</p>
                <a href="{{ route('user.progres-perbaikan') }}" style="margin-top:8px; display:inline-block; color:#3498db; text-decoration:none; font-weight:600; font-size:0.85rem;">Lihat progres →</a>
            </div>
            <div style="padding:20px; border-radius:6px; background:#e8f5e9; border-left:4px solid #27ae60;">
                <h4 style="margin:0 0 12px 0; color:#333;">✅ Aspirasi Selesai</h4>
                <div style="font-size:2rem; font-weight:700; color:#27ae60;">{{ $selesai }}</div>
                <p style="margin:6px 0 0 0; font-size:0.85rem; color:#666;">Aspirasi yang sudah selesai</p>
                <a href="{{ route('user.aspirasi-histori') }}" style="margin-top:8px; display:inline-block; color:#27ae60; text-decoration:none; font-weight:600; font-size:0.85rem;">Lihat detail →</a>
            </div>
        </div>
    </div>

    <!-- Quick Links Section -->
    <div class="dashboard-section">
        <h2 style="color:#2c3e50; margin-bottom:20px;">🔗 Akses Cepat</h2>
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));">
            <a href="{{ route('user.aspirasi-histori') }}" style="padding:16px; border-radius:6px; background:#3498db; color:white; text-decoration:none; font-weight:600; text-align:center; transition:background 0.3s; display:block; border:2px solid #3498db;">
                📚 Histori Aspirasi
            </a>
            <a href="{{ route('user.umpan-balik') }}" style="padding:16px; border-radius:6px; background:#9b59b6; color:white; text-decoration:none; font-weight:600; text-align:center; transition:background 0.3s; display:block; border:2px solid #9b59b6;">
                💬 Umpan Balik
            </a>
            <a href="{{ route('user.progres-perbaikan') }}" style="padding:16px; border-radius:6px; background:#16a085; color:white; text-decoration:none; font-weight:600; text-align:center; transition:background 0.3s; display:block; border:2px solid #16a085;">
                🎯 Progres Perbaikan
            </a>
            <a href="{{ route('aspirasis.create') }}" style="padding:16px; border-radius:6px; background:#27ae60; color:white; text-decoration:none; font-weight:600; text-align:center; transition:background 0.3s; display:block; border:2px solid #27ae60;">
                ➕ Buat Aspirasi
            </a>
        </div>
    </div>

    <!-- Help Section -->
    <div class="dashboard-section" style="background:#e3f2fd; border:1px solid #90caf9;">
        <h2 style="color:#084298; margin-bottom:12px;">ℹ️ Informasi Penting</h2>
        <ul style="color:#084298; margin-left:20px; line-height:1.8;">
            <li>👉 Gunakan menu di sebelah kiri untuk mengakses setiap fitur secara terpisah</li>
            <li>📋 Lihat <strong>Histori Aspirasi</strong> untuk melihat semua aspirasi yang Anda buat</li>
            <li>💬 Cek <strong>Umpan Balik</strong> untuk melihat respons admin terhadap aspirasi Anda</li>
            <li>🎯 Pantau <strong>Progres Perbaikan</strong> untuk melihat tahap penyelesaian aspirasi</li>
        </ul>
    </div>

    <script>
        // Set active menu
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                if (link.getAttribute('href') === '{{ route('dashboard') }}') {
                    link.classList.add('active');
                }
            });
        });
    </script>
@endsection