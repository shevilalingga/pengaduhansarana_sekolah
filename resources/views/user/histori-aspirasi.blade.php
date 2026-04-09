@extends('layouts.admin-layout')

@section('title', 'Histori Aspirasi Saya')

@section('content')
    <h1 style="margin-bottom:28px; color:#2c3e50; font-size:2rem;">📚 Histori Aspirasi Saya</h1>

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

    <div class="dashboard-section">
        <div style="margin-bottom:20px;">
            <p style="font-size:1rem; color:#666;">Total Aspirasi: <strong style="color:#3498db; font-size:1.2rem;">{{ $total }}</strong></p>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:900px; font-size:0.95rem;">
                <thead>
                    <tr style="background:#3498db; color:white;">
                        <th style="text-align:left; padding:14px; font-weight:700;">No</th>
                        <th style="text-align:left; padding:14px; font-weight:700;">Tanggal</th>
                        <th style="text-align:left; padding:14px; font-weight:700;">NIS/Siswa</th>
                        <th style="text-align:left; padding:14px; font-weight:700;">Kategori</th>
                        <th style="text-align:left; padding:14px; font-weight:700;">Lokasi</th>
                        <th style="text-align:center; padding:14px; font-weight:700;">Gambar</th>
                        <th style="text-align:left; padding:14px; font-weight:700;">Status</th>
                        <th style="text-align:center; padding:14px; font-weight:700;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $key => $aspirasi)
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding:12px;">{{ $key + 1 }}</td>
                            <td style="padding:12px;">{{ $aspirasi->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding:12px;">
                                <span style="font-weight:600;">{{ $aspirasi->siswa->nis ?? '-' }}</span><br>
                                <span style="font-size:0.85rem; color:#666;">{{ $aspirasi->siswa->kelas ?? '-' }}</span>
                            </td>
                            <td style="padding:12px;">{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                            <td style="padding:12px;">{{ $aspirasi->lokasi ?? '-' }}</td>
                            <td style="padding:12px; text-align:center;">
                                @if($aspirasi->gambar)
                                    <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" 
                                         style="height:50px; width:50px; object-fit:cover; border-radius:6px; cursor:pointer; border:2px solid #3498db;"
                                         onclick="openDetailModal({{ $aspirasi->id }}, '{{ $aspirasi->siswa->nis ?? '-' }}', '{{ $aspirasi->siswa->kelas ?? '-' }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ addslashes($aspirasi->lokasi) }}', '{{ $aspirasi->status }}', '{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}', @js($aspirasi->keterangan ?? ''), @js($aspirasi->feedback ?? ''))" />
                                @else
                                    <span style="color:#999; font-style:italic;">-</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @if($aspirasi->status == 'Menunggu')
                                    <span style="background:#fff3cd; color:#856404; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⏳ Menunggu</span>
                                @elseif($aspirasi->status == 'Proses')
                                    <span style="background:#cfe2ff; color:#084298; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">⚙️ Proses</span>
                                @elseif($aspirasi->status == 'Selesai')
                                    <span style="background:#d1e7dd; color:#0f5132; padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600;">✅ Selesai</span>
                                @endif
                            </td>
                            <td style="padding:12px; text-align:center;">
                                <button onclick="openDetailModal({{ $aspirasi->id }}, '{{ $aspirasi->siswa->nis ?? '-' }}', '{{ $aspirasi->siswa->kelas ?? '-' }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ addslashes($aspirasi->lokasi) }}', '{{ $aspirasi->status }}', '{{ $aspirasi->gambar ? asset('uploads/aspirasis/' . $aspirasi->gambar) : '' }}', @js($aspirasi->keterangan ?? ''), @js($aspirasi->feedback ?? ''))" 
                                        style="background:#3498db; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">
                                    👁️ Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding:24px; text-align:center; color:#999;">📭 Belum ada aspirasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="detailModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); overflow-y:auto;">
        <div style="background:#fff; margin:30px auto; padding:25px; border-radius:12px; width:90%; max-width:650px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <span onclick="closeDetailModal()" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-bottom:20px; border-bottom:2px solid #f1f1f1; padding-bottom:10px;">📋 Detail Aspirasi</h2>
            
            <div id="detailImage" style="text-align:center; margin-bottom:20px;"></div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:20px;">
                <div><strong>NIS:</strong> <div id="detailNIS"></div></div>
                <div><strong>Kelas:</strong> <div id="detailKelas"></div></div>
                <div><strong>Kategori:</strong> <div id="detailKategori"></div></div>
                <div><strong>Status:</strong> <div id="detailStatus" style="margin-top:5px;"></div></div>
            </div>

            <div style="margin-bottom:15px;">
                <strong>Lokasi:</strong>
                <div id="detailLokasi" style="padding:10px; background:#f8f9fa; border-radius:5px; border:1px solid #ddd;"></div>
            </div>

            <div style="margin-bottom:15px;">
                <strong>Keterangan:</strong>
                <div id="detailKeterangan" style="padding:10px; background:#f8f9fa; border-radius:5px; border:1px solid #ddd; white-space:pre-wrap;"></div>
            </div>

            <div id="feedbackSection" style="display:none; margin-top:20px; padding:15px; background:#e3f2fd; border-left:5px solid #2196f3; border-radius:5px;">
                <strong>💬 Balasan Admin:</strong>
                <div id="detailFeedback" style="margin-top:5px; white-space:pre-wrap;"></div>
            </div>

            <button onclick="closeDetailModal()" style="width:100%; margin-top:25px; padding:12px; background:#95a5a6; color:white; border:none; border-radius:6px; cursor:pointer; font-weight:bold;">Tutup</button>
        </div>
    </div>

    <script>
        function openDetailModal(id, nis, kelas, kategori, lokasi, status, imageSrc, keterangan, feedback) {
            document.getElementById('detailNIS').innerText = nis;
            document.getElementById('detailKelas').innerText = kelas;
            document.getElementById('detailKategori').innerText = kategori;
            document.getElementById('detailLokasi').innerText = lokasi;
            document.getElementById('detailKeterangan').innerText = keterangan || '-';

            // Status Badge
            let statusHTML = '';
            if (status === 'Menunggu') statusHTML = '<span style="background:#fff3cd; color:#856404; padding:5px 10px; border-radius:4px; font-size:0.8rem;">⏳ Menunggu</span>';
            else if (status === 'Proses') statusHTML = '<span style="background:#cfe2ff; color:#084298; padding:5px 10px; border-radius:4px; font-size:0.8rem;">⚙️ Proses</span>';
            else if (status === 'Selesai') statusHTML = '<span style="background:#d1e7dd; color:#0f5132; padding:5px 10px; border-radius:4px; font-size:0.8rem;">✅ Selesai</span>';
            document.getElementById('detailStatus').innerHTML = statusHTML;

            // Image logic
            document.getElementById('detailImage').innerHTML = imageSrc ? 
                `<img src="${imageSrc}" style="max-width:100%; max-height:250px; border-radius:8px; border:1px solid #ddd;">` : 
                `<div style="padding:20px; background:#eee; border-radius:8px;">Tidak ada gambar</div>`;

            // Feedback logic
            const fbSec = document.getElementById('feedbackSection');
            if (feedback && feedback.trim() !== "") {
                fbSec.style.display = 'block';
                document.getElementById('detailFeedback').innerText = feedback;
            } else {
                fbSec.style.display = 'none';
            }

            document.getElementById('detailModal').style.display = 'block';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        // Close on outside click
        window.onclick = function(e) {
            if (e.target == document.getElementById('detailModal')) closeDetailModal();
        }
    </script>
@endsection