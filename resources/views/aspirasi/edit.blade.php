@extends('layouts.admin-layout')

@section('title', 'Edit Aspirasi')

@section('content')
    <div class="dashboard-section" style="max-width:800px; margin:0 auto;">
        <div class="section-title">
            ✏️ Edit Aspirasi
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

            <div style="padding:12px; background:#fff3cd; border-left:4px solid #ffc107; border-radius:6px; margin-bottom:20px;">
                <strong style="color:#856404;">⚠️ Informasi:</strong>
                <p style="margin:6px 0 0 0; color:#656464; font-size:0.95rem;">
                    Aspirasi hanya dapat diubah jika status masih <strong>"Menunggu"</strong>. Setelah admin memulai proses, Anda tidak bisa mengubahnya lagi.
                </p>
            </div>

            <form method="POST" action="{{ route('aspirasis.update', $aspirasi) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if(auth()->user()->isAdmin())
                    <div style="margin-bottom:20px;">
                        <label for="status" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Status Aspirasi <span style="color:#e74c3c;">*</span></label>
                        <select id="status" name="status" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;">
                            <option value="Menunggu" {{ old('status', $aspirasi->status) == 'Menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                            <option value="Proses" {{ old('status', $aspirasi->status) == 'Proses' ? 'selected' : '' }}>⚙️ Proses</option>
                            <option value="Selesai" {{ old('status', $aspirasi->status) == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        </select>
                    </div>

                    <div style="margin-bottom:24px;">
                        <label for="feedback" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Umpan Balik Admin</label>
                        <textarea id="feedback" name="feedback" rows="4" placeholder="Tambahkan catatan atau tindakan yang sudah dilakukan..." style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem; font-family:Arial, sans-serif;">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                        <small style="color:#666; display:block; margin-top:4px;">Opsional, tampilkan informasi kepada siswa tentang proses aspirasi.</small>
                    </div>
                @else
                    <div style="margin-bottom:20px;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Siswa (Tidak bisa diubah)</label>
                        <div style="padding:10px; background:#f5f5f5; border:1px solid #ddd; border-radius:6px; color:#666;">
                            {{ $aspirasi->siswa->nis }} - {{ $aspirasi->siswa->kelas }}
                        </div>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Kategori (Tidak bisa diubah)</label>
                        <div style="padding:10px; background:#f5f5f5; border:1px solid #ddd; border-radius:6px; color:#666;">
                            {{ $aspirasi->kategori->ket_kategori }}
                        </div>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label for="lokasi" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Lokasi <span style="color:#e74c3c;">*</span></label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $aspirasi->lokasi) }}" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;">
                    </div>

                    <div style="margin-bottom:24px;">
                        <label for="keterangan" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Keterangan/Deskripsi <span style="color:#e74c3c;">*</span></label>
                        <textarea id="keterangan" name="keterangan" rows="5" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem; font-family:Arial, sans-serif;">{{ old('keterangan', $aspirasi->keterangan) }}</textarea>
                    </div>

                    @if($aspirasi->gambar)
                        <div style="margin-bottom:20px;">
                            <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Gambar Saat Ini</label>
                            <div style="padding:12px; background:#f5f5f5; border:1px solid #ddd; border-radius:6px;">
                                <img src="{{ asset('uploads/aspirasis/' . $aspirasi->gambar) }}" alt="Gambar"
                                     style="max-width:200px; height:auto; border-radius:6px; border:1px solid #ddd;" />
                            </div>
                        </div>
                    @endif

                    <div style="margin-bottom:24px;">
                        <label for="gambar" style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">Ganti Gambar (opsional)</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-size:0.95rem;" />
                        <small style="color:#666; display:block; margin-top:4px;">Jenis file: jpeg, png, jpg, gif. Maksimal 2MB.</small>
                    </div>
                @endif

                <div style="display:flex; gap:12px;">
                    <button type="submit" style="background:#3498db; color:white; padding:10px 24px; border:none; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.95rem; transition:background 0.3s;">
                        ✅ Simpan Perubahan
                    </button>
                    <a href="{{ route('aspirasis.show', $aspirasi) }}" style="background:#95a5a6; color:white; padding:10px 24px; border-radius:6px; text-decoration:none; font-weight:600; font-size:0.95rem; display:inline-flex; align-items:center;">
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