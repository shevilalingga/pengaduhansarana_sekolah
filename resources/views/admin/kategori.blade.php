@extends('layouts.admin-layout')

@section('title', 'Kategori')

@section('content')
    <div class="dashboard-section">
        <div class="section-title">
            🏷️ Kategori Aspirasi
        </div>
        <div class="section-content">
            <div style="margin-bottom:20px;">
                <button onclick="document.getElementById('addKategoriModal').style.display='block'" style="background:#3498db; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer; font-weight:600;">
                    ➕ Tambah Kategori
                </button>
            </div>

            @if(session('success'))
                <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:700px; font-size:0.95rem;">
                    <thead>
                        <tr style="background:#3498db; color:white;">
                            <th style="text-align:left; padding:14px; font-weight:700;">No</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Kategori</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Jumlah Aspirasi</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $key => $kategori)
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:12px;">{{ $key + 1 }}</td>
                                <td style="padding:12px; font-weight:600;">{{ $kategori->ket_kategori }}</td>
                                <td style="padding:12px; text-align:center;">{{ $kategori->aspirasis_count }}</td>
                                <td style="padding:12px; text-align:center; display:flex; gap:8px; justify-content:center;">
                                    <button onclick="openEditKategoriModal({{ $kategori->id }}, '{{ $kategori->ket_kategori }}')" style="background:#27ae60; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">✏️ Edit</button>
                                    <form method="POST" action="{{ route('kategoris.destroy', $kategori) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:#e74c3c; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding:24px; text-align:center; color:#999;">
                                    📭 Belum ada kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kategori -->
    <div id="addKategoriModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; border-radius:8px; width:90%; max-width:500px;">
            <span onclick="document.getElementById('addKategoriModal').style.display='none'" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-top:0;">Tambah Kategori Baru</h2>
            <form method="POST" action="{{ route('kategoris.store') }}">
                @csrf
                <div style="margin-bottom:16px;">
                    <label for="ket_kategori" style="display:block; margin-bottom:6px; font-weight:600;">Nama Kategori</label>
                    <input id="ket_kategori" type="text" name="ket_kategori" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" style="flex:1; background:#3498db; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Simpan</button>
                    <button type="button" onclick="document.getElementById('addKategoriModal').style.display='none'" style="flex:1; background:#95a5a6; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div id="editKategoriModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; border-radius:8px; width:90%; max-width:500px;">
            <span onclick="document.getElementById('editKategoriModal').style.display='none'" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-top:0;">Edit Kategori</h2>
            <form id="editKategoriForm" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom:16px;">
                    <label for="editKetKategori" style="display:block; margin-bottom:6px; font-weight:600;">Nama Kategori</label>
                    <input id="editKetKategori" type="text" name="ket_kategori" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" style="flex:1; background:#27ae60; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Simpan</button>
                    <button type="button" onclick="document.getElementById('editKategoriModal').style.display='none'" style="flex:1; background:#95a5a6; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditKategoriModal(id, ketKategori) {
            document.getElementById('editKetKategori').value = ketKategori;
            document.getElementById('editKategoriForm').action = '/kategoris/' + id;
            document.getElementById('editKategoriModal').style.display = 'block';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                if (link.getAttribute('href') === '{{ route('admin.kategori') }}') {
                    link.classList.add('active');
                }
            });
        });
    </script>
@endsection