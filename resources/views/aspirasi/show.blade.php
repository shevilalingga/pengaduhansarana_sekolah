@extends('layouts.admin-layout')

@section('title', 'Detail Aspirasi')

@section('content')
    <div style="max-width:900px; margin:0 auto;">
        @if (session('success'))
            <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="dashboard-section">
            <div class="section-title">
                📋 Detail Aspirasi
            </div>
            <div class="section-content">
                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:20px; margin-bottom:20px;">
                    <div>
                        <strong style="color:#666;">NIS Siswa:</strong><br>
                        <span style="font-size:1.1rem; color:#2c3e50;">{{ $aspirasi->siswa->nis }}</span>
                    </div>
                    <div>
                        <strong style="color:#666;">Kelas:</strong><br>
                        <span style="font-size:1.1rem; color:#2c3e50;">{{ $aspirasi->siswa->kelas }}</span>
                    </div>
                    <div>
                        <strong style="color:#666;">Kategori:</strong><br>
                        <span style="font-size:1.1rem; color:#2c3e50;">{{ $aspirasi->kategori->ket_kategori }}</span>
                    </div>
                    <div>
                        <strong style="color:#666;">Lokasi:</strong><br>
                        <span style="font-size:1.1rem; color:#2c3e50;">{{ $aspirasi->lokasi }}</span>
                    </div>
                </div>

                <div style="margin-bottom:20px;">
                    <strong style="color:#666;">Keterangan:</strong><br>
                    <div style="background:#f8f9fa; padding:12px; border-radius:6px; border-left:4px solid #3498db; margin-top:8px; line-height:1.6;">
                        {{ $aspirasi->keterangan }}
                    </div>
                </div>

                @if($aspirasi->gambar)
                    <div style="margin-bottom:20px;">
                        <strong style="color:#666;">Gambar Aspirasi:</strong><br>
                        <div style="background:#f8f9fa; padding:12px; border-radius:6px; border-left:4px solid #3498db; margin-top:8px;">
                            <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" alt="Gambar Aspirasi"
                                 style="max-width:100%; height:auto; max-height:400px; border-radius:6px; border:1px solid #ddd;" />
                        </div>
                    </div>
                @endif

                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin-bottom:20px;">
                    <div style="padding:12px; background:#f8f9fa; border-radius:6px; border-left:4px solid #3498db;">
                        <strong style="color:#666; font-size:0.85rem;">Status</strong><br>
                        @if($aspirasi->status == 'Menunggu')
                            <span style="background:#fff3cd; color:#856404; padding:6px 10px; border-radius:4px; font-size:0.9rem; font-weight:600; display:inline-block; margin-top:4px;">⏳ Menunggu</span>
                        @elseif($aspirasi->status == 'Proses')
                            <span style="background:#cfe2ff; color:#084298; padding:6px 10px; border-radius:4px; font-size:0.9rem; font-weight:600; display:inline-block; margin-top:4px;">⚙️ Proses</span>
                        @elseif($aspirasi->status == 'Selesai')
                            <span style="background:#d1e7dd; color:#0f5132; padding:6px 10px; border-radius:4px; font-size:0.9rem; font-weight:600; display:inline-block; margin-top:4px;">✅ Selesai</span>
                        @endif
                    </div>
                    <div style="padding:12px; background:#f8f9fa; border-radius:6px; border-left:4px solid #3498db;">
                        <strong style="color:#666; font-size:0.85rem;">Dibuat</strong><br>
                        <span style="font-size:0.9rem; margin-top:4px; display:block;">{{ $aspirasi->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div style="padding:12px; background:#f8f9fa; border-radius:6px; border-left:4px solid #3498db;">
                        <strong style="color:#666; font-size:0.85rem;">Diupdate</strong><br>
                        <span style="font-size:0.9rem; margin-top:4px; display:block;">{{ $aspirasi->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                @if($aspirasi->feedback)
                    <div style="margin-bottom:20px; padding:16px; background:#e3f2fd; border-left:4px solid #2196f3; border-radius:6px;">
                        <strong style="color:#1976d2;">💬 Umpan Balik dari Admin:</strong>
                        <div style="margin-top:12px; color:#333; line-height:1.6;">
                            {{ $aspirasi->feedback }}
                        </div>
                    </div>
                @endif

                <div style="display:flex; gap:12px; align-items:center; padding-top:12px; border-top:1px solid #ddd;">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('aspirasis.edit', $aspirasi) }}" style="background:#3498db; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.9rem;">
                            ✏️ Ubah Status
                        </a>
                    @elseif($aspirasi->user_id === auth()->id() && $aspirasi->status === 'Menunggu')
                        <a href="{{ route('aspirasis.edit', $aspirasi) }}" style="background:#3498db; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.9rem;">
                            ✏️ Edit
                        </a>
                        <form method="POST" action="{{ route('aspirasis.destroy', $aspirasi) }}" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus aspirasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#e74c3c; color:white; padding:8px 16px; border:none; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.9rem;">
                                🗑️ Hapus
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('dashboard') }}" style="background:#95a5a6; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.9rem; {{ auth()->user()->isAdmin() ? '' : ($aspirasi->user_id === auth()->id() && $aspirasi->status === 'Menunggu' ? '' : 'margin-left:auto;') }}">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>

        @if($aspirasi->user_id === auth()->id() && $aspirasi->status === 'Menunggu')
            <div class="dashboard-section" style="background:#fef3cd; border-left:4px solid #ffc107;">
                <div class="section-title" style="color:#856404;">
                    ℹ️ Informasi
                </div>
                <div class="section-content" style="color:#333;">
                    Aspirasi yang masih status <strong>"Menunggu"</strong> dapat Anda ubah atau hapus. Setelah admin mulai memproses, aspirasi tidak bisa diubah lagi.
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                link.classList.remove('active');
            });
        });
    </script>
@endsection