@extends('layouts.admin-layout')

@section('title', 'Dashboard Admin')

@section('content')
    <div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:28px;">
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd;">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">📊 Total Aspirasi</div>
            <div style="font-size:2.5rem; font-weight:700; color:#3498db;">{{ $aspirasiCount }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd;">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">🏷️ Kategori</div>
            <div style="font-size:2.5rem; font-weight:700; color:#3498db;">{{ $kategoriCount }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd;">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">⏳ Menunggu</div>
            <div style="font-size:2.5rem; font-weight:700; color:#e67e22;">{{ $pendingCount }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd;">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">⚙️ Proses</div>
            <div style="font-size:2.5rem; font-weight:700; color:#f39c12;">{{ $inProgressCount }}</div>
        </div>
        <div style="padding:20px; border-radius:6px; background:#ffffff; border:1px solid #ddd;">
            <div style="font-size:0.9rem; color:#666; margin-bottom:8px;">✅ Selesai</div>
            <div style="font-size:2.5rem; font-weight:700; color:#27ae60;">{{ $completedCount }}</div>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-title">
            🔍 Filter Aspirasi
            <button class="toggle-btn" onclick="toggleSection(this)"></button>
        </div>
        <div class="section-content">
            <form method="GET" action="{{ route('admin.home') }}" style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));">
                <div>
                    <label for="date" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Tanggal</label>
                    <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;" />
                </div>
                <div>
                    <label for="month" style="display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem; color:#2c3e50;">Per Bulan</label>
                    <input id="month" name="month" type="month" value="{{ $filters['month'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;" />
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
                    <button type="submit" style="flex:1; background:#3498db; color:#fff; padding:10px 16px; border:none; border-radius:4px; cursor:pointer; font-weight:600; font-size:0.95rem;">Terapkan Filter</button>
                    <a href="{{ route('admin.home') }}" style="background:#95a5a6; color:#fff; padding:10px 16px; border-radius:4px; text-decoration:none; font-weight:600; font-size:0.95rem; text-align:center;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="dashboard-section" id="progress">
        <div class="section-title">
            🎯 Progres Perbaikan Aspirasi
            <button class="toggle-btn" onclick="toggleSection(this)"></button>
        </div>
        <div class="section-content">
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:900px; font-size:0.95rem;">
                    <thead>
                        <tr style="background:#3498db; color:white;">
                            <th style="text-align:left; padding:14px; font-weight:700;">No</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Tanggal</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Pengirim (Akun)</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Kategori</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Gambar</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Status</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Progress</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $key => $aspirasi)
                            @php
                                $safeKet = str_replace(["\r", "\n"], ' ', $aspirasi->keterangan ?? '-');
                                $imgUrl = $aspirasi->gambar ? asset('uploads/aspirasis/' . $aspirasi->gambar) : '';
                                
                                // Mengambil data user yang login saat mengirim aspirasi
                                $namaUser = $aspirasi->user->name ?? 'Anonim';
                                $nisUser = $aspirasi->user->siswa->nis ?? '-';
                                $kelasUser = $aspirasi->user->siswa->kelas ?? '-';
                            @endphp
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:12px;">{{ $key + 1 }}</td>
                                <td style="padding:12px;">{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                                <td style="padding:12px;">
                                    <div style="font-weight:700; color:#2c3e50;">{{ $namaUser }}</div>
                                    <div style="font-size:0.85rem; color:#666;">NIS: {{ $nisUser }} | {{ $kelasUser }}</div>
                                </td>
                                <td style="padding:12px;">{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                                <td style="padding:12px; text-align:center;">
                                    @if($aspirasi->gambar)
                                        <img src="{{ $imgUrl }}" style="height:50px; width:50px; object-fit:cover; border-radius:6px; cursor:pointer;" 
                                             onclick="openDetailModal('{{ $namaUser }}', '{{ $nisUser }}', '{{ $kelasUser }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ $aspirasi->lokasi }}', '{{ $aspirasi->status }}', '{{ $imgUrl }}', '{{ $safeKet }}')" />
                                    @else
                                        <span style="color:#999; font-style:italic;">-</span>
                                    @endif
                                </td>
                                <td style="padding:12px;">
                                    <span style="padding:4px 8px; border-radius:3px; font-size:0.85rem; font-weight:600; 
                                        {{ $aspirasi->status == 'Selesai' ? 'background:#d1e7dd; color:#0f5132;' : ($aspirasi->status == 'Proses' ? 'background:#cfe2ff; color:#084298;' : 'background:#fff3cd; color:#856404;') }}">
                                        {{ $aspirasi->status }}
                                    </span>
                                </td>
                                <td style="padding:12px;">
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <div style="flex:1; background:#e9ecef; border-radius:4px; height:15px; overflow:hidden; min-width:80px;">
                                            <div style="background:#27ae60; height:100%; width:{{ $aspirasi->progress ?? 0 }}%;"></div>
                                        </div>
                                        <span style="font-weight:600;">{{ $aspirasi->progress ?? 0 }}%</span>
                                    </div>
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <button onclick="openDetailModal('{{ $namaUser }}', '{{ $nisUser }}', '{{ $kelasUser }}', '{{ $aspirasi->kategori->ket_kategori ?? '-' }}', '{{ $aspirasi->lokasi }}', '{{ $aspirasi->status }}', '{{ $imgUrl }}', '{{ $safeKet }}')" 
                                            style="background:#3498db; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">
                                        👁️ Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding:24px; text-align:center; color:#999;">📭 Belum ada data aspirasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="detailModal" style="display:none; position:fixed; z-index:2000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); overflow-y:auto;">
        <div style="background:#fff; margin:30px auto; padding:25px; border-radius:12px; width:90%; max-width:600px; position:relative;">
            <span onclick="closeDetailModal()" style="position:absolute; right:20px; top:15px; font-size:24px; cursor:pointer; color:#999;">&times;</span>
            <h3 style="margin-bottom:20px; color:#2c3e50; border-bottom:2px solid #eee; padding-bottom:10px;">📋 Detail Aspirasi</h3>
            
            <div id="modalImage" style="text-align:center; margin-bottom:20px;"></div>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; background:#f8f9fa; padding:15px; border-radius:8px;">
                <div style="grid-column: span 2;">
                    <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Nama Pengirim</label>
                    <strong id="modalNama" style="font-size:1rem;">-</strong>
                </div>
                <div>
                    <label style="font-size:0.8rem; color:#7f8c8d; display:block;">NIS</label>
                    <span id="modalNIS">-</span>
                </div>
                <div>
                    <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Kelas</label>
                    <span id="modalKelas">-</span>
                </div>
                <div>
                    <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Kategori</label>
                    <span id="modalKategori">-</span>
                </div>
                <div>
                    <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Status</label>
                    <div id="modalStatus"></div>
                </div>
            </div>

            <div style="margin-top:15px;">
                <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Lokasi Kejadian</label>
                <div id="modalLokasi" style="padding:10px; background:#fff; border:1px solid #ddd; border-radius:4px; margin-top:5px;">-</div>
            </div>

            <div style="margin-top:15px;">
                <label style="font-size:0.8rem; color:#7f8c8d; display:block;">Isi Laporan</label>
                <div id="modalKeterangan" style="padding:10px; background:#fff; border:1px solid #ddd; border-radius:4px; margin-top:5px; white-space:pre-wrap; min-height:80px;">-</div>
            </div>

            <button onclick="closeDetailModal()" style="width:100%; margin-top:20px; background:#95a5a6; color:#fff; padding:12px; border:none; border-radius:6px; cursor:pointer; font-weight:700;">Tutup</button>
        </div>
    </div>

    <script>
        function toggleSection(btn) {
            btn.classList.toggle('collapsed');
            const content = btn.closest('.dashboard-section').querySelector('.section-content');
            content.classList.toggle('collapsed');
        }

        function openDetailModal(nama, nis, kelas, kategori, lokasi, status, image, ket) {
            document.getElementById('modalNama').innerText = nama;
            document.getElementById('modalNIS').innerText = nis;
            document.getElementById('modalKelas').innerText = kelas;
            document.getElementById('modalKategori').innerText = kategori;
            document.getElementById('modalLokasi').innerText = lokasi;
            document.getElementById('modalKeterangan').innerText = ket;
            
            let statusBadge = status === 'Selesai' ? '<span style="color:#27ae60; font-weight:700;">✅ Selesai</span>' : 
                              (status === 'Proses' ? '<span style="color:#3498db; font-weight:700;">⚙️ Proses</span>' : '<span style="color:#e67e22; font-weight:700;">⏳ Menunggu</span>');
            document.getElementById('modalStatus').innerHTML = statusBadge;

            document.getElementById('modalImage').innerHTML = image ? `<img src="${image}" style="max-width:100%; max-height:250px; border-radius:8px; border:3px solid #eee;">` : `<div style="padding:30px; background:#eee; color:#999; border-radius:8px;">Tidak ada gambar</div>`;
            
            document.getElementById('detailModal').style.display = 'block';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        window.onclick = function(e) { if(e.target == document.getElementById('detailModal')) closeDetailModal(); }
    </script>

    <style>
        .section-content.collapsed { display: none; }
        .toggle-btn::after { content: '▲'; font-size: 12px; color: #999; }
        .toggle-btn.collapsed::after { content: '▼'; }
        .toggle-btn { background: none; border: none; cursor: pointer; float: right; }
        table th { border-bottom: 2px solid #eee; }
    </style>
@endsection