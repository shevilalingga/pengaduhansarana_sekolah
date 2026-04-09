@extends('layouts.admin-layout')

@section('content')
<style>
    /* 1. Background & Container Setup */
    body {
        background-color: #f8f9fa;
    }

    .container {
        padding-top: 20px;
        max-width: 1100px;
    }

    h1 {
        font-weight: 700;
        color: #334155;
        font-size: 1.75rem;
        margin-bottom: 30px;
    }

    /* 2. Card Styling */
    .card-aspirasi {
        background: #ffffff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .card-aspirasi:hover {
        transform: translateY(-4px);
    }

    /* 3. Progress Bar Pill */
    .progress-container {
        background-color: #f1f5f9;
        border-radius: 999px;
        height: 14px;
        overflow: hidden;
        margin: 15px 0;
        border: 1px solid #e2e8f0;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 1s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    /* 4. Status Badges */
    .status-badge {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .bg-waiting { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .bg-working { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .bg-done { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

    /* 5. Button & Thumbnails */
    .btn-detail {
        background-color: #3b82f6;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
    }

    .img-thumb {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* 6. Modal Overlay & Animation */
    #progresModal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(8px);
        overflow-y: auto;
    }

    .modal-content-custom {
        background: #fff;
        margin: 40px auto;
        padding: 30px;
        border-radius: 20px;
        max-width: 600px;
        width: 90%;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        animation: modalSlide 0.3s ease-out;
    }

    @keyframes modalSlide {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<div class="container">
    <h1>📈 Progres Perbaikan Aspirasi Saya</h1>

    @forelse($aspirasis as $aspirasi)
        @php
            $persen = 0;
            $statusClass = 'bg-waiting';
            $barColor = '#f59e0b';
            
            if($aspirasi->status == 'Menunggu') { 
                $persen = 25; 
            } elseif($aspirasi->status == 'Proses') { 
                $persen = 75; 
                $statusClass = 'bg-working';
                $barColor = '#3b82f6';
            } elseif($aspirasi->status == 'Selesai') { 
                $persen = 100; 
                $statusClass = 'bg-done';
                $barColor = '#10b981';
            }
        @endphp

        <div class="card card-aspirasi">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="font-weight-bold mb-1">{{ $aspirasi->kategori->ket_kategori }}</h4>
                        <small class="text-muted">NIS: {{ $aspirasi->siswa->nis }} | Kelas: {{ $aspirasi->siswa->kelas }}</small>
                    </div>
                    <span class="status-badge {{ $statusClass }}">{{ $aspirasi->status }}</span>
                </div>

                <div class="mb-3">
                    <p class="mb-1"><strong>📍 Lokasi:</strong> {{ $aspirasi->lokasi }}</p>
                    <p class="text-muted small"><strong>📝 Ket:</strong> {{ Str::limit($aspirasi->keterangan, 70) }}</p>
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="font-weight-bold text-secondary">PROGRES PENYELESAIAN</small>
                        <small class="font-weight-bold" style="color: {{ $barColor }};">{{ $persen }}%</small>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar-fill" style="width: {{ $persen }}%; background-color: {{ $barColor }};"></div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center pt-3 border-top">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn-detail" 
                                onclick="showProgresDetail(
                                    '{{ $aspirasi->kategori->ket_kategori }}', 
                                    '{{ $aspirasi->lokasi }}', 
                                    '{{ $persen }}%', 
                                    '{{ $aspirasi->status }}', 
                                    @js($aspirasi->keterangan), 
                                    @js($aspirasi->feedback),
                                    '{{ $aspirasi->gambar ? asset('uploads/aspirasis/' . $aspirasi->gambar) : '' }}'
                                )">
                            🔍 Lihat Detail
                        </button>
                        @if($aspirasi->gambar)
                            <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" class="img-thumb">
                        @endif
                    </div>
                    <small class="text-muted" style="font-size: 0.7rem;">📅 {{ $aspirasi->created_at->format('d M Y') }}</small>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center p-5 bg-white rounded shadow-sm">
            <p class="text-muted">Belum ada data progres perbaikan.</p>
        </div>
    @endforelse
</div>

<div id="progresModal">
    <div class="modal-content-custom">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 id="modalJudul" style="font-weight: 800; margin: 0;">Detail</h3>
            <span onclick="closeProgresModal()" style="cursor:pointer; font-size: 1.5rem;">&times;</span>
        </div>
        
        <div class="mb-4">
            <label style="font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase;">📍 Lokasi</label>
            <div id="modalLokasi" class="p-3 bg-light rounded border"></div>
        </div>

        <div class="mb-4">
            <label style="font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase;">📝 Keterangan Laporan</label>
            <div id="modalKeterangan" class="p-3 bg-light rounded border" style="white-space: pre-wrap;"></div>
        </div>

        <div id="modalGambarContainer" class="mb-4" style="display:none;">
            <label style="font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase;">📸 Foto Lampiran</label>
            <div class="text-center p-2 border rounded bg-light">
                <img id="modalGambar" src="" style="max-width: 100%; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            </div>
        </div>

        <div id="modalFeedbackSection" class="mb-4 p-4 rounded" style="background: #eff6ff; border: 1px solid #dbeafe; display:none;">
            <label style="font-size: 0.7rem; font-weight: 800; color: #2563eb; text-transform: uppercase;">💬 Balasan Admin</label>
            <div id="modalFeedback" class="mt-1" style="color: #1e40af; font-weight: 500;"></div>
        </div>

        <button onclick="closeProgresModal()" class="btn btn-secondary btn-block mt-2 py-3" style="border-radius: 12px; font-weight: 700;">Tutup</button>
    </div>
</div>

<script>
    function showProgresDetail(kategori, lokasi, persen, status, keterangan, feedback, gambarUrl) {
        document.getElementById('modalJudul').innerText = kategori;
        document.getElementById('modalLokasi').innerText = lokasi;
        document.getElementById('modalKeterangan').innerText = keterangan || "Tidak ada keterangan.";

        // Handle Gambar
        const imgContainer = document.getElementById('modalGambarContainer');
        const imgElement = document.getElementById('modalGambar');
        if (gambarUrl) {
            imgElement.src = gambarUrl;
            imgContainer.style.display = 'block';
        } else {
            imgContainer.style.display = 'none';
        }

        // Handle Feedback
        const fbSec = document.getElementById('modalFeedbackSection');
        if (feedback && feedback.trim() !== "") {
            fbSec.style.display = 'block';
            document.getElementById('modalFeedback').innerText = feedback;
        } else {
            fbSec.style.display = 'none';
        }

        document.getElementById('progresModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeProgresModal() {
        document.getElementById('progresModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    window.onclick = function(e) {
        if (e.target == document.getElementById('progresModal')) closeProgresModal();
    }
</script>
@endsection