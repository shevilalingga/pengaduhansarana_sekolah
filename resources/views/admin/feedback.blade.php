@extends('layouts.admin-layout')

@section('title', 'Umpan Balik Aspirasi')

@section('content')
    <div class="dashboard-section">
        <div class="section-title">
            💬 Umpan Balik Aspirasi
        </div>
        <div class="section-content">
            @if(session('success'))
                <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($aspirasis->isEmpty())
                <div style="padding:24px; text-align:center; color:#999; background:#f5f5f5; border-radius:6px;">
                    📭 Semua aspirasi sudah mendapat umpan balik atau telah selesai.
                </div>
            @else
                <div style="display:grid; gap:20px;">
                    @foreach($aspirasis as $aspirasi)
                        <div style="border:1px solid #ddd; border-radius:8px; padding:20px; background:#fafafa;">
                            <!-- Header Info -->
                            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:16px; margin-bottom:16px; padding-bottom:16px; border-bottom:2px solid #eee;">
                                <div>
                                    <span style="font-size:0.85rem; color:#666; display:block; margin-bottom:4px;"><strong>NIS Siswa</strong></span>
                                    <span style="font-size:1rem; font-weight:600;">{{ $aspirasi->siswa->nis ?? '-' }}</span>
                                </div>
                                <div>
                                    <span style="font-size:0.85rem; color:#666; display:block; margin-bottom:4px;"><strong>Kelas</strong></span>
                                    <span style="font-size:1rem; font-weight:600;">{{ $aspirasi->siswa->kelas ?? '-' }}</span>
                                </div>
                                <div>
                                    <span style="font-size:0.85rem; color:#666; display:block; margin-bottom:4px;"><strong>Kategori</strong></span>
                                    <span style="font-size:1rem; font-weight:600;">{{ $aspirasi->kategori->ket_kategori ?? '-' }}</span>
                                </div>
                                <div>
                                    <span style="font-size:0.85rem; color:#666; display:block; margin-bottom:4px;"><strong>Status</strong></span>
                                    @if($aspirasi->status == 'Menunggu')
                                        <span style="background:#fff3cd; color:#856404; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⏳ Menunggu</span>
                                    @elseif($aspirasi->status == 'Proses')
                                        <span style="background:#cfe2ff; color:#084298; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⚙️ Proses</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Aspirasi Details -->
                            <div style="margin-bottom:16px; padding:12px; background:#f9f9f9; border-radius:6px; border-left:4px solid #3498db;">
                                <div style="margin-bottom:8px;">
                                    <span style="font-size:0.9rem; color:#666;"><strong>Lokasi:</strong></span>
                                    <span style="margin-left:8px; color:#333;">{{ $aspirasi->lokasi }}</span>
                                </div>
                                <div>
                                    <span style="font-size:0.9rem; color:#666;"><strong>Keterangan:</strong></span>
                                    <div style="margin-top:4px; padding:8px; background:#fff; border-radius:4px; border:1px solid #eee; color:#333;">
                                        {{ $aspirasi->keterangan }}
                                    </div>
                                </div>
                                @if($aspirasi->gambar)
                                    <div style="margin-top:8px;">
                                        <span style="font-size:0.9rem; color:#666;"><strong>Gambar:</strong></span>
                                        <div style="margin-top:4px;">
                                            <a href="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" target="_blank">
                                                <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" alt="Gambar"
                                                     style="max-width:200px; height:auto; border-radius:4px; border:1px solid #ddd; cursor:pointer;" />
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Feedback Form -->
                            <div style="padding:16px; background:#e3f2fd; border-radius:6px;">
                                <form method="POST" action="{{ route('aspirasi.feedback', $aspirasi) }}">
                                    @csrf
                                    <div style="margin-bottom:12px;">
                                        <label style="display:block; font-weight:600; margin-bottom:6px; color:#2c3e50;">
                                            💬 Umpan Balik
                                        </label>
                                        <textarea name="feedback" 
                                                  placeholder="Masukkan umpan balik atau respons untuk aspirasi ini..."
                                                  style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:4px; font-family:inherit; min-height:80px; resize:vertical;">{{ $aspirasi->feedback }}</textarea>
                                        @error('feedback')
                                            <span style="color:#e74c3c; font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" style="background:#27ae60; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">
                                        💾 Simpan Umpan Balik
                                    </button>
                                </form>
                            </div>

                            <!-- Tanggal -->
                            <div style="margin-top:12px; font-size:0.85rem; color:#999; text-align:right;">
                                Dikirim: {{ $aspirasi->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                if (link.getAttribute('href') === '{{ route('admin.feedback') }}') {
                    link.classList.add('active');
                }
            });
        });
    </script>
@endsection