@extends('layouts.admin-layout')

@section('title', 'Umpan Balik Aspirasi Saya')

@section('content')
    <h1 style="margin-bottom:28px; color:#2c3e50; font-size:2rem;">💬 Umpan Balik Aspirasi Saya</h1>

    @if (session('success'))
        <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Umpan Balik Section -->
    <div class="dashboard-section">
        <div style="margin-bottom:20px;">
            <p style="font-size:1rem; color:#666;">Total Umpan Balik: <strong style="color:#3498db; font-size:1.2rem;">{{ $total }}</strong></p>
        </div>

        @if($total > 0)
            <div style="display:grid; gap:16px;">
                @forelse($aspirasis as $key => $aspirasi)
                    <div style="padding:16px; border-radius:6px; background:#f8f9fa; border-left:4px solid #3498db; border:1px solid #ddd;">
                        <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:12px;">
                            <div>
                                <strong style="color:#2c3e50; font-size:1rem;">{{ $aspirasi->kategori->ket_kategori ?? 'Kategori' }}</strong><br>
                                <span style="font-size:0.85rem; color:#666;">NIS: {{ $aspirasi->siswa->nis ?? '-' }} | Kelas: {{ $aspirasi->siswa->kelas ?? '-' }}</span>
                            </div>
                            <span style="font-size:0.85rem; color:#999;">{{ $aspirasi->updated_at->format('d/m/Y H:i') }}</span>
                        </div>

                        <div style="padding:12px; background:white; border-radius:4px; color:#333; line-height:1.6; margin-bottom:12px; border:1px solid #e0e0e0;">
                            <strong style="color:#3498db;">Umpan Balik:</strong><br>
                            <div style="margin-top:8px; white-space:pre-wrap; word-wrap:break-word;">{{ $aspirasi->feedback }}</div>
                        </div>

                        <div style="display:flex; gap:8px; align-items:center;">
                            @if($aspirasi->status == 'Selesai')
                                <span style="background:#d1e7dd; color:#0f5132; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">✅ Sudah Selesai</span>
                            @elseif($aspirasi->status == 'Proses')
                                <span style="background:#cfe2ff; color:#084298; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⚙️ Masih Dalam Proses</span>
                            @else
                                <span style="background:#fff3cd; color:#856404; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⏳ Menunggu</span>
                            @endif
                            <button onclick="openDetailModal({{ $aspirasi->id }}, '{{ $aspirasi->siswa->nis ?? '-' }}', '{{ $aspirasi->siswa->kelas ?? '-' }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ $aspirasi->lokasi }}', '{{ $aspirasi->status }}', '{{ $aspirasi->gambar ? asset('uploads/aspirasis/' . $aspirasi->gambar) : '' }}', @json($aspirasi->keterangan ?? ''), @json($aspirasi->feedback ?? ''))" 
                                    style="margin-left:auto; background:#3498db; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">
                                👁️ Detail Lengkap
                            </button>
                        </div>

                        @if($aspirasi->gambar)
                            <div style="margin-top:12px; padding-top:12px; border-top:1px solid #ddd;">
                                <span style="font-size:0.85rem; color:#666; font-weight:600;">📸 Gambar Aspirasi:</span>
                                <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" alt="Gambar"
                                     style="height:80px; width:80px; object-fit:cover; border-radius:6px; cursor:pointer; border:2px solid #3498db; margin-top:8px;"
                                     onclick="openDetailModal({{ $aspirasi->id }}, '{{ $aspirasi->siswa->nis ?? '-' }}', '{{ $aspirasi->siswa->kelas ?? '-' }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ $aspirasi->lokasi }}', '{{ $aspirasi->status }}', '{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}', @json($aspirasi->keterangan ?? ''), @json($aspirasi->feedback ?? ''))" />
                            </div>
                        @endif
                    </div>
                @empty
                @endforelse
            </div>
        @else
            <div style="padding:24px; text-align:center; color:#999; background:#f8f9fa; border-radius:6px; border:1px solid #ddd;">
                <div style="font-size:2rem; margin-bottom:8px;">📭</div>
                <div style="font-size:1rem;">Anda belum menerima umpan balik dari admin.</div>
                <div style="font-size:0.85rem; margin-top:8px; color:#bbb;">Buat aspirasi terlebih dahulu dan tunggu admin memberikan umpan balik.</div>
                <a href="{{ route('aspirasis.create') }}" style="color:#3498db; text-decoration:none; font-weight:600; margin-top:12px; display:inline-block;">➕ Buat Aspirasi Baru</a>
            </div>
        @endif
    </div>

    <!-- Modal Detail Aspirasi -->
    <div id="detailModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); overflow-y:auto;">
        <div style="background-color:#fefefe; margin:40px auto; padding:30px; border:1px solid #888; border-radius:8px; width:90%; max-width:600px;">
            <span onclick="closeDetailModal()" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-top:0; margin-bottom:20px;">📋 Detail Aspirasi Saya</h2>
            
            <div id="detailContent" style="background:#f9f9f9; padding:20px; border-radius:6px;">
                <!-- Gambar -->
                <div id="detailImage" style="margin-bottom:20px; text-align:center;"></div>
                
                <!-- Info Aspirasi -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px;">
                    <div>
                        <span style="font-size:0.85rem; color:#666; font-weight:600;">NIS Siswa</span>
                        <div style="font-size:1rem; color:#333; font-weight:600; margin-top:4px;" id="detailNIS">-</div>
                    </div>
                    <div>
                        <span style="font-size:0.85rem; color:#666; font-weight:600;">Kelas</span>
                        <div style="font-size:1rem; color:#333; font-weight:600; margin-top:4px;" id="detailKelas">-</div>
                    </div>
                    <div>
                        <span style="font-size:0.85rem; color:#666; font-weight:600;">Kategori</span>
                        <div style="font-size:1rem; color:#333; font-weight:600; margin-top:4px;" id="detailKategori">-</div>
                    </div>
                    <div>
                        <span style="font-size:0.85rem; color:#666; font-weight:600;">Status</span>
                        <div id="detailStatus" style="margin-top:4px;"></div>
                    </div>
                </div>

                <!-- Lokasi -->
                <div style="margin-bottom:16px;">
                    <span style="font-size:0.85rem; color:#666; font-weight:600;">Lokasi</span>
                    <div style="padding:10px; background:#fff; border:1px solid #ddd; border-radius:4px; margin-top:4px; color:#333;" id="detailLokasi">-</div>
                </div>

                <!-- Keterangan -->
                <div style="margin-bottom:16px;">
                    <span style="font-size:0.85rem; color:#666; font-weight:600;">Keterangan Aspirasi</span>
                    <div style="padding:12px; background:#fff; border:1px solid #ddd; border-radius:4px; margin-top:4px; color:#333; line-height:1.6; min-height:80px; max-height:150px; overflow-y:auto; white-space:pre-wrap; word-wrap:break-word;" id="detailKeterangan">-</div>
                </div>

                <!-- Umpan Balik -->
                <div id="feedbackSection" style="margin-bottom:16px; display:none;">
                    <span style="font-size:0.85rem; color:#666; font-weight:600;">Umpan Balik dari Admin</span>
                    <div style="padding:12px; background:#e3f2fd; border:1px solid #90caf9; border-radius:4px; margin-top:4px; color:#333; line-height:1.6; white-space:pre-wrap; word-wrap:break-word;" id="detailFeedback">-</div>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:20px;">
                <button onclick="closeDetailModal()" style="flex:1; background:#95a5a6; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openDetailModal(id, nis, kelas, kategori, lokasi, status, imageSrc, keterangan, feedback) {
            document.getElementById('detailNIS').innerHTML = nis;
            document.getElementById('detailKelas').innerHTML = kelas;
            document.getElementById('detailKategori').innerHTML = kategori;
            document.getElementById('detailLokasi').innerHTML = lokasi;
            document.getElementById('detailKeterangan').innerHTML = keterangan || '-';
            
            let statusHTML = '';
            if (status === 'Menunggu') {
                statusHTML = '<span style="background:#fff3cd; color:#856404; padding:6px 12px; border-radius:3px; font-size:0.85rem; font-weight:600;">⏳ Menunggu</span>';
            } else if (status === 'Proses') {
                statusHTML = '<span style="background:#cfe2ff; color:#084298; padding:6px 12px; border-radius:3px; font-size:0.85rem; font-weight:600;">⚙️ Proses</span>';
            } else if (status === 'Selesai') {
                statusHTML = '<span style="background:#d1e7dd; color:#0f5132; padding:6px 12px; border-radius:3px; font-size:0.85rem; font-weight:600;">✅ Selesai</span>';
            }
            document.getElementById('detailStatus').innerHTML = statusHTML;
            
            let imageHTML = '';
            if (imageSrc) {
                imageHTML = '<img src="' + imageSrc + '" alt="Gambar" style="max-width:100%; max-height:300px; border-radius:6px; border:2px solid #3498db;" />';
            } else {
                imageHTML = '<div style="padding:40px; background:#e9ecef; border-radius:6px; color:#999; text-align:center;">Tidak ada gambar</div>';
            }
            document.getElementById('detailImage').innerHTML = imageHTML;
            
            if (feedback) {
                document.getElementById('feedbackSection').style.display = 'block';
                document.getElementById('detailFeedback').innerHTML = feedback;
            } else {
                document.getElementById('feedbackSection').style.display = 'none';
            }
            
            document.getElementById('detailModal').style.display = 'block';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const detailModal = document.getElementById('detailModal');
            if (event.target === detailModal) {
                detailModal.style.display = 'none';
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.getElementById('detailModal').style.display = 'none';
            }
        });
    </script>
@endsection