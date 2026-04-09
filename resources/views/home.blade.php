@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div style="max-width:1400px; margin:0 auto; padding:0 16px;">
        <h1>Dashboard Admin</h1>

        <p>Selamat datang, {{ auth()->user()->name }}!</p>
        <p>Gunakan dashboard ini untuk memantau aspirasi seluruh siswa dan status penyelesaiannya.</p>

        <div style="display:grid; gap:16px; grid-template-columns:repeat(3, minmax(220px, 1fr)); margin-top:24px;">
        <div style="padding:16px; border-radius:12px; background:#eef2ff; border:1px solid #dbeafe;">
            <strong style="display:block; margin-bottom:12px; color:#3730a3;">Total Aspirasi</strong>
            <span style="font-size:2rem; font-weight:700;">{{ $aspirasiCount }}</span>
        </div>
        <div style="padding:16px; border-radius:12px; background:#ecfdf5; border:1px solid #d1fae5;">
            <strong style="display:block; margin-bottom:12px; color:#115e59;">Total Siswa</strong>
            <span style="font-size:2rem; font-weight:700;">{{ $siswaCount }}</span>
        </div>
        <div style="padding:16px; border-radius:12px; background:#f0f9ff; border:1px solid #bae6fd;">
            <strong style="display:block; margin-bottom:12px; color:#0369a1;">Total Kategori</strong>
            <span style="font-size:2rem; font-weight:700;">{{ $kategoriCount }}</span>
        </div>
    </div>

    <div style="display:grid; gap:12px; grid-template-columns:repeat(3, minmax(220px, 1fr)); margin-top:20px;">
        <div style="padding:16px; border-radius:12px; background:#fff7ed; border:1px solid #ffedd5;">
            <strong style="display:block; margin-bottom:8px; color:#c2410c;">Menunggu</strong>
            <span style="font-size:1.75rem; font-weight:700;">{{ $pendingCount }}</span>
        </div>
        <div style="padding:16px; border-radius:12px; background:#ecfeff; border:1px solid #cffafe;">
            <strong style="display:block; margin-bottom:8px; color:#0f766e;">Proses</strong>
            <span style="font-size:1.75rem; font-weight:700;">{{ $inProgressCount }}</span>
        </div>
        <div style="padding:16px; border-radius:12px; background:#ecfccb; border:1px solid #d9f99d;">
            <strong style="display:block; margin-bottom:8px; color:#365314;">Selesai</strong>
            <span style="font-size:1.75rem; font-weight:700;">{{ $completedCount }}</span>
        </div>
    </div>

    <form method="GET" action="{{ route('home') }}" style="margin-top:28px; padding:20px; border-radius:12px; background:#ffffff; border:1px solid #d1d5db;">
        <h2 style="margin-top:0; color:#1d4ed8;">Filter Aspirasi</h2>
        <div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));">
            <div>
                <label for="date" style="display:block; margin-bottom:6px; font-weight:600;">Per tanggal</label>
                <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;" />
            </div>
            <div>
                <label for="month" style="display:block; margin-bottom:6px; font-weight:600;">Per bulan</label>
                <input id="month" name="month" type="month" value="{{ $filters['month'] ?? '' }}" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;" />
            </div>
            <div>
                <label for="siswa_id" style="display:block; margin-bottom:6px; font-weight:600;">Per siswa</label>
                <select id="siswa_id" name="siswa_id" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="">Semua siswa</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ (isset($filters['siswa_id']) && $filters['siswa_id'] == $siswa->id) ? 'selected' : '' }}>{{ $siswa->nis }} - {{ $siswa->kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="kategori_id" style="display:block; margin-bottom:6px; font-weight:600;">Per kategori</label>
                <select id="kategori_id" name="kategori_id" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="">Semua kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ (isset($filters['kategori_id']) && $filters['kategori_id'] == $kategori->id) ? 'selected' : '' }}>{{ $kategori->ket_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" style="display:block; margin-bottom:6px; font-weight:600;">Status penyelesaian</label>
                <select id="status" name="status" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="">Semua status</option>
                    <option value="Menunggu" {{ (isset($filters['status']) && $filters['status'] == 'Menunggu') ? 'selected' : '' }}>Menunggu</option>
                    <option value="Proses" {{ (isset($filters['status']) && $filters['status'] == 'Proses') ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ (isset($filters['status']) && $filters['status'] == 'Selesai') ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>
        <div style="margin-top:16px; display:flex; gap:12px; flex-wrap:wrap;">
            <button type="submit" style="background:#2563eb; color:#fff; padding:10px 20px; border:none; border-radius:8px; cursor:pointer;">Terapkan filter</button>
            <a href="{{ route('home') }}" style="background:#64748b; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none;">Reset</a>
        </div>
    </form>

    <section style="margin-top:28px; padding:20px; border-radius:12px; background:#ffffff; border:1px solid #d1d5db;">
        <h2 style="margin-top:0; color:#1d4ed8;">List Aspirasi Keseluruhan</h2>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:880px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Tanggal</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Siswa</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Kategori</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Lokasi</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Status</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Feedback</th>
                        <th style="text-align:left; padding:12px; border-bottom:1px solid #e2e8f0;">Histori</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $aspirasi)
                        <tr>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->created_at->format('d-m-Y') }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->siswa->nis ?? '-' }} / {{ $aspirasi->siswa->kelas ?? '-' }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->lokasi }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->status }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->feedback ?? 'Belum ada' }}</td>
                            <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $aspirasi->updated_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:12px; text-align:center;">Belum ada aspirasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </div>
@endsection