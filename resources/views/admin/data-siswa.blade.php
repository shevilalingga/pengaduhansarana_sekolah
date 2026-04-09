@extends('layouts.admin-layout')

@section('title', 'Data Siswa')

@section('content')
    <div class="dashboard-section">
        <div class="section-title">
            👥 Data Siswa
        </div>
        <div class="section-content">
            <div style="margin-bottom:20px;">
                <button onclick="document.getElementById('addSiswaModal').style.display='block'" style="background:#3498db; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer; font-weight:600;">
                    ➕ Tambah Siswa
                </button>
            </div>

            @if(session('success'))
                <div style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #badbcc;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:800px; font-size:0.95rem;">
                    <thead>
                        <tr style="background:#3498db; color:white;">
                            <th style="text-align:left; padding:14px; font-weight:700;">No</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">NIS</th>
                            <th style="text-align:left; padding:14px; font-weight:700;">Kelas</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Jumlah Aspirasi</th>
                            <th style="text-align:center; padding:14px; font-weight:700;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $key => $siswa)
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:12px;">{{ $key + 1 }}</td>
                                <td style="padding:12px; font-weight:600;">{{ $siswa->nis }}</td>
                                <td style="padding:12px;">{{ $siswa->kelas }}</td>
                                <td style="padding:12px; text-align:center;">{{ $siswa->aspirasis_count }}</td>
                                <td style="padding:12px; text-align:center; display:flex; gap:8px; justify-content:center;">
                                    <button onclick="openEditSiswaModal({{ $siswa->id }}, '{{ $siswa->nis }}', '{{ $siswa->kelas }}')" style="background:#27ae60; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">✏️ Edit</button>
                                    <form method="POST" action="{{ route('siswas.destroy', $siswa) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:#e74c3c; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem; font-weight:600;">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:24px; text-align:center; color:#999;">
                                    📭 Belum ada data siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Siswa -->
    <div id="addSiswaModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; border-radius:8px; width:90%; max-width:500px;">
            <span onclick="document.getElementById('addSiswaModal').style.display='none'" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-top:0;">Tambah Siswa Baru</h2>
            <form method="POST" action="{{ route('siswas.store') }}">
                @csrf
                <div style="margin-bottom:16px;">
                    <label for="nis" style="display:block; margin-bottom:6px; font-weight:600;">NIS</label>
                    <input id="nis" type="text" name="nis" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="margin-bottom:16px;">
                    <label for="kelas" style="display:block; margin-bottom:6px; font-weight:600;">Kelas</label>
                    <input id="kelas" type="text" name="kelas" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" style="flex:1; background:#3498db; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Simpan</button>
                    <button type="button" onclick="document.getElementById('addSiswaModal').style.display='none'" style="flex:1; background:#95a5a6; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Siswa -->
    <div id="editSiswaModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; border-radius:8px; width:90%; max-width:500px;">
            <span onclick="document.getElementById('editSiswaModal').style.display='none'" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 style="margin-top:0;">Edit Siswa</h2>
            <form id="editSiswaForm" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom:16px;">
                    <label for="editNis" style="display:block; margin-bottom:6px; font-weight:600;">NIS</label>
                    <input id="editNis" type="text" name="nis" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="margin-bottom:16px;">
                    <label for="editKelas" style="display:block; margin-bottom:6px; font-weight:600;">Kelas</label>
                    <input id="editKelas" type="text" name="kelas" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"/>
                </div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" style="flex:1; background:#27ae60; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Simpan</button>
                    <button type="button" onclick="document.getElementById('editSiswaModal').style.display='none'" style="flex:1; background:#95a5a6; color:white; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditSiswaModal(id, nis, kelas) {
            document.getElementById('editNis').value = nis;
            document.getElementById('editKelas').value = kelas;
            document.getElementById('editSiswaForm').action = '/siswas/' + id;
            document.getElementById('editSiswaModal').style.display = 'block';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                if (link.getAttribute('href') === '{{ route('admin.data-siswa') }}') {
                    link.classList.add('active');
                }
            });
        });
    </script>
@endsection