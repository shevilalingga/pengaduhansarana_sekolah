@extends('layouts.admin-layout')

@section('title', 'Buat Aspirasi Baru')

@section('content')
    <div class="dashboard-section" style="max-width:800px; margin:0 auto;">
        <div class="section-title">
            ✍️ Buat Aspirasi Baru
        </div>
        <div class="section-content">
            @if ($errors->any())
                <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin-bottom:16px; border:1px solid #f5c6cb;">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin:8px 0 0 0; padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li style="margin:4px 0;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aspirasis.store') }}" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:20px;">
                    <label for="siswa_id" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Pilih Siswa <span style="color:#e74c3c;">*</span></label>
                    <select id="siswa_id" name="siswa_id" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nis }} - {{ $siswa->kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:20px;">
                    <label for="kategori_id" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Kategori Aspirasi <span style="color:#e74c3c;">*</span></label>
                    <select id="kategori_id" name="kategori_id" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:20px;">
                    <label for="lokasi" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Lokasi <span style="color:#e74c3c;">*</span></label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Lab Komputer, Ruang Kelas 10A, Halaman Sekolah" value="{{ old('lokasi') }}" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;">
                </div>

                <div style="margin-bottom:24px;">
                    <label for="keterangan" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Keterangan/Deskripsi <span style="color:#e74c3c;">*</span></label>
                    <textarea id="keterangan" name="keterangan" rows="5" placeholder="Jelaskan secara detail tentang aspirasi/keluhan Anda..." required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem; font-family:Arial, sans-serif;">{{ old('keterangan') }}</textarea>
                    <small style="color:#666; display:block; margin-top:4px;">Minimal 10 karakter, maksimal 500 karakter</small>
                </div>

                <div style="margin-bottom:24px;">
                    <label for="gambar" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Upload Gambar (opsional)</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;" />
                    <small style="color:#666; display:block; margin-top:4px;">Jenis file: jpeg, png, jpg, gif. Maksimal 2MB.</small>
                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit" style="background:#3498db; color:white; padding:10px 24px; border:none; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.95rem; transition:background 0.3s;">
                        ✅ Kirim Aspirasi
                    </button>
                    <a href="{{ route('dashboard') }}" style="background:#95a5a6; color:white; padding:10px 24px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.95rem; display:inline-flex; align-items:center;">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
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