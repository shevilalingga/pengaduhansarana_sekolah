@extends('layouts.admin-layout')

@section('title', 'Laporan Aspirasi')

@section('content')
    <div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:28px;">
        <div style="padding:20px; border-radius:6px; background:#fff8e1; border:1px solid #ffe0b2; display:flex; flex-direction:column; gap:6px;">
            <span style="font-size:0.85rem; color:#b35d00; font-weight:700;">⏳ Menunggu</span>
            <span style="font-size:1.8rem; font-weight:700; color:#b35d00;">{{ $pendingCount }}</span>
            <span style="font-size:0.85rem; color:#666;">Aspirasi belum terproses</span>
        </div>
        <div style="padding:20px; border-radius:6px; background:#e3f2fd; border:1px solid #bbdefb; display:flex; flex-direction:column; gap:6px;">
            <span style="font-size:0.85rem; color:#0b3d91; font-weight:700;">⚙️ Proses</span>
            <span style="font-size:1.8rem; font-weight:700; color:#0b3d91;">{{ $inProgressCount }}</span>
            <span style="font-size:0.85rem; color:#666;">Aspirasi sedang diproses</span>
        </div>
        <div style="padding:20px; border-radius:6px; background:#e8f5e9; border:1px solid #c8e6c9; display:flex; flex-direction:column; gap:6px;">
            <span style="font-size:0.85rem; color:#196f3d; font-weight:700;">✅ Selesai</span>
            <span style="font-size:1.8rem; font-weight:700; color:#196f3d;">{{ $completedCount }}</span>
            <span style="font-size:0.85rem; color:#666;">Aspirasi yang sudah ditutup</span>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-title">
            🔍 Filter Aspirasi
            <button class="toggle-btn" onclick="toggleSection(this)"></button>
        </div>
        <div class="section-content">
            <form method="GET" action="{{ route('admin.laporan-aspirasi') }}" style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));">
                <div>
                    <label for="date" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Tanggal</label>
                    <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;" />
                </div>
                <div>
                    <label for="month" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Bulan</label>
                    <input id="month" name="month" type="month" value="{{ $filters['month'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;" />
                </div>
                <div>
                    <label for="siswa_id" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Siswa</label>
                    <select id="siswa_id" name="siswa_id" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;">
                        <option value="">-- Semua siswa --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ (isset($filters['siswa_id']) && $filters['siswa_id'] == $siswa->id) ? 'selected' : '' }}>{{ $siswa->nis }} - {{ $siswa->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="kategori_id" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Kategori</label>
                    <select id="kategori_id" name="kategori_id" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;">
                        <option value="">-- Semua kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ (isset($filters['kategori_id']) && $filters['kategori_id'] == $kategori->id) ? 'selected' : '' }}>{{ $kategori->ket_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem;">Status</label>
                    <select id="status" name="status" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-size:0.95rem;">
                        <option value="">-- Semua status --</option>
                        <option value="Menunggu" {{ (isset($filters['status']) && $filters['status'] == 'Menunggu') ? 'selected' : '' }}>⏳ Menunggu</option>
                        <option value="Proses" {{ (isset($filters['status']) && $filters['status'] == 'Proses') ? 'selected' : '' }}>⚙️ Proses</option>
                        <option value="Selesai" {{ (isset($filters['status']) && $filters['status'] == 'Selesai') ? 'selected' : '' }}>✅ Selesai</option>
                    </select>
                </div>
                <div style="display:flex; gap:8px; align-items:flex-end;">
                    <button type="submit" style="flex:1; background:#3498db; color:#fff; padding:10px 16px; border:none; border-radius:4px; cursor:pointer; font-weight:600; font-size:0.95rem;">Terapkan</button>
                    <a href="{{ route('admin.laporan-aspirasi') }}" style="background:#95a5a6; color:#fff; padding:10px 16px; border-radius:4px; text-decoration:none; font-weight:600; font-size:0.95rem; text-align:center;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-title">
            📋 Laporan Seluruh Aspirasi
            <button class="toggle-btn" onclick="toggleSection(this)"></button>
        </div>
        <div class="section-content">
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:1000px; font-size:0.95rem;">
                    <thead>
                        <tr style="background:#3498db; color:white;">
                            <th style="padding:14px; text-align:left;">No</th>
                            <th style="padding:14px; text-align:left;">Tanggal</th>
                            <th style="padding:14px; text-align:left;">NIS/Siswa</th>
                            <th style="padding:14px; text-align:left;">Kategori</th>
                            <th style="padding:14px; text-align:left;">Lokasi</th>
                            <th style="padding:14px; text-align:center;">Gambar</th>
                            <th style="padding:14px; text-align:center;">Status</th>
                            <th style="padding:14px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $key => $aspirasi)
                            @php
                                // Menyiapkan data untuk dikirim ke Javascript agar aman dari karakter aneh
                                $detailData = json_encode([
                                    'nis' => $aspirasi->siswa->nis ?? '-',
                                    'kelas' => $aspirasi->siswa->kelas ?? '-',
                                    'kategori' => $aspirasi->kategori->ket_kategori ?? '-',
                                    'lokasi' => $aspirasi->lokasi,
                                    'status' => $aspirasi->status,
                                    'gambar' => $aspirasi->gambar ? asset('uploads/aspirasis/' . $aspirasi->gambar) : null,
                                    'keterangan' => $aspirasi->keterangan ?? '-'
                                ]);
                            @endphp
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:12px;">{{ $key + 1 }}</td>
                                <td style="padding:12px;">{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                                <td style="padding:12px;">
                                    <strong>{{ $aspirasi->siswa->nis ?? '-' }}</strong><br>
                                    <small>{{ $aspirasi->siswa->kelas ?? '-' }}</small>
                                </td>
                                <td style="padding:12px;">{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                                <td style="padding:12px;">{{ $aspirasi->lokasi }}</td>
                                <td style="padding:12px; text-align:center;">
                                    @if($aspirasi->gambar)
                                        <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" 
                                             style="height:50px; width:50px; object-fit:cover; border-radius:4px; cursor:pointer;"
                                             onclick='openDetailModal({!! $detailData !!})'>
                                    @else
                                        <span style="color:#ccc;">-</span>
                                    @endif
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <span style="padding:4px 8px; border-radius:4px; font-size:0.8rem; 
                                        {{ $aspirasi->status == 'Menunggu' ? 'background:#fff3cd; color:#856404;' : '' }}
                                        {{ $aspirasi->status == 'Proses' ? 'background:#cfe2ff; color:#084298;' : '' }}
                                        {{ $aspirasi->status == 'Selesai' ? 'background:#d1e7dd; color:#0f5132;' : '' }}">
                                        {{ $aspirasi->status }}
                                    </span>
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <button onclick="openEditStatusModal({{ $aspirasi->id }}, '{{ $aspirasi->status }}')" 
                                            style="background:#27ae60; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">
                                        ✏️ Ubah
                                    </button>
                                    <button onclick='openDetailModal({!! $detailData !!})' 
                                            style="background:#3498db; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">
                                        👁️ Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" style="text-align:center; padding:20px;">Data tidak ditemukan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="detailModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); overflow-y:auto;">
        <div style="background:white; margin:50px auto; width:90%; max-width:600px; border-radius:8px; padding:20px; position:relative;">
            <span onclick="closeDetailModal()" style="position:absolute; right:20px; top:15px; font-size:24px; cursor:pointer;">&times;</span>
            <h3>📋 Detail Aspirasi</h3>
            <hr>
            <div id="detailContent">
                <div id="detailImageArea" style="text-align:center; margin-bottom:15px;"></div>
                <table style="width:100%; border-collapse:collapse;">
                    <tr><td style="padding:8px; font-weight:bold; width:30%;">NIS / Kelas</td><td id="valNis"></td></tr>
                    <tr><td style="padding:8px; font-weight:bold;">Kategori</td><td id="valKategori"></td></tr>
                    <tr><td style="padding:8px; font-weight:bold;">Status</td><td id="valStatus"></td></tr>
                    <tr><td style="padding:8px; font-weight:bold;">Lokasi</td><td id="valLokasi"></td></tr>
                    <tr><td style="padding:8px; font-weight:bold;">Keterangan</td><td id="valKeterangan" style="background:#f9f9f9; border:1px solid #eee; padding:10px; border-radius:4px;"></td></tr>
                </table>
            </div>
            <button onclick="closeDetailModal()" style="width:100%; margin-top:20px; padding:10px; background:#95a5a6; color:white; border:none; border-radius:4px; cursor:pointer;">Tutup</button>
        </div>
    </div>

    <div id="editStatusModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6);">
        <div style="background:white; margin:100px auto; width:90%; max-width:400px; border-radius:8px; padding:20px;">
            <h3>Ubah Status</h3>
            <form id="editStatusForm" method="POST">
                @csrf
                @method('PUT')
                <select id="editStatusSelect" name="status" style="width:100%; padding:10px; margin:15px 0; border-radius:4px; border:1px solid #ddd;">
                    <option value="Menunggu">⏳ Menunggu</option>
                    <option value="Proses">⚙️ Proses</option>
                    <option value="Selesai">✅ Selesai</option>
                </select>
                <div style="display:flex; gap:10px;">
                    <button type="submit" style="flex:1; background:#27ae60; color:white; border:none; padding:10px; border-radius:4px; cursor:pointer;">Simpan</button>
                    <button type="button" onclick="document.getElementById('editStatusModal').style.display='none'" style="flex:1; background:#95a5a6; color:white; border:none; padding:10px; border-radius:4px; cursor:pointer;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSection(btn) {
            const content = btn.closest('.dashboard-section').querySelector('.section-content');
            content.style.display = content.style.display === 'none' ? 'block' : 'none';
        }

        function openEditStatusModal(id, currentStatus) {
            document.getElementById('editStatusSelect').value = currentStatus;
            document.getElementById('editStatusForm').action = '/aspirasis/' + id; // Sesuaikan route store Anda
            document.getElementById('editStatusModal').style.display = 'block';
        }

        function openDetailModal(data) {
            document.getElementById('valNis').innerText = data.nis + ' / ' + data.kelas;
            document.getElementById('valKategori').innerText = data.kategori;
            document.getElementById('valLokasi').innerText = data.lokasi;
            document.getElementById('valKeterangan').innerText = data.keterangan;
            document.getElementById('valStatus').innerText = data.status;

            const imgArea = document.getElementById('detailImageArea');
            if (data.gambar) {
                imgArea.innerHTML = `<img src="${data.gambar}" style="max-width:100%; max-height:250px; border-radius:8px; border:1px solid #ddd;">`;
            } else {
                imgArea.innerHTML = `<div style="padding:20px; background:#eee; color:#999; border-radius:8px;">Tidak ada gambar</div>`;
            }

            document.getElementById('detailModal').style.display = 'block';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('detailModal')) closeDetailModal();
            if (event.target == document.getElementById('editStatusModal')) document.getElementById('editStatusModal').style.display = 'none';
        }
    </script>
@endsection