@extends('layout')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #0f172a; margin: 0;">📋 Riwayat Pesanan</h1>
            <p style="color: var(--muted); margin-top: 0.5rem;">Daftar lengkap semua pesanan rental HP</p>
        </div>
        <div>
            <a href="{{ route('index') }}" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.9rem;">← Kembali Ke Awal</a>
        </div>
    </div>

    @if(Auth::guard('pengguna')->check() && Auth::guard('pengguna')->user()->rentals->where('status', 'pending')->count() > 0)
        <div style="background: #fef3c7; color: #92400e; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid #f59e0b;">
            <strong>⚠️ Pesanan Anda Sedang Diproses:</strong> Anda memiliki {{ Auth::guard('pengguna')->user()->rentals->where('status', 'pending')->count() }} pesanan HP yang menunggu konfirmasi dari admin. Silakan unggah bukti transfer untuk mempercepat proses.
        </div>
    @endif

    <!-- Session Info -->
    @if(session('info'))
        <div style="background: #dbeafe; color: #1e40af; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid #3b82f6;">
            ✓ {{ session('info') }}
        </div>
    @endif

    <!-- Tabel Riwayat Pesanan -->
    <div style="background: var(--card); border-radius: 0.75rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        @if($rentals->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">No.</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Nama HP</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Tanggal Peminjaman</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Durasi</th>
                            <th style="padding: 1rem; text-align: right; font-weight: 600; color: #0f172a;">Total Harga</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #0f172a;">Status</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #0f172a;">Bukti</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #0f172a;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentals->sortByDesc('created_at') as $index => $rental)
                            <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background=''">
                                <td style="padding: 1rem; color: #0f172a; font-weight: 500;">{{ $index + 1 }}</td>
                                <td style="padding: 1rem; color: #0f172a; font-weight: 500;">
                                    {{ $rental->hp ? ($rental->hp->brand . ' ' . $rental->hp->model) : 'HP Tidak Ditemukan' }}
                                </td>
                                <td style="padding: 1rem; color: var(--muted); font-size: 0.9rem;">
                                    {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                                </td>
                                <td style="padding: 1rem; color: var(--muted); font-size: 0.9rem;">
                                    {{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} hari
                                </td>
                                <td style="padding: 1rem; text-align: right; color: var(--accent); font-weight: 600;">
                                    Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    @php
                                        $statusBg = [
                                            'pending' => '#fbbf24',
                                            'approved' => '#10b981',
                                            'rejected' => '#ef4444',
                                            'completed' => '#06b6d4'
                                        ];
                                        $statusText = [
                                            'pending' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            'completed' => 'Selesai'
                                        ];
                                    @endphp
                                    <span style="padding: 0.4rem 0.8rem; background: {{ $statusBg[$rental->status] ?? '#6b7280' }}; color: white; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; display: inline-block; white-space: nowrap;">
                                        {{ $statusText[$rental->status] ?? ucfirst($rental->status) }}
                                    </span>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    @if($rental->bukti_transfer)
                                        <span style="color: #059669; font-weight: 700; font-size: 1.2rem;">✓</span>
                                    @else
                                        <span style="color: #dc2626; font-weight: 700; font-size: 1.2rem;">✗</span>
                                    @endif
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <a href="{{ route('rentals.processing', $rental->id) }}" style="padding: 0.4rem 0.8rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; display: inline-block; transition: background 0.2s;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Statistik -->
            <div style="padding: 1.5rem; background: #f9fafb; border-top: 1px solid #e5e7eb; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div style="text-align: center; padding: 1rem;">
                    <p style="color: var(--muted); font-size: 0.9rem; margin: 0;">Total Pesanan</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--accent); margin: 0.5rem 0 0 0;">{{ $rentals->count() }}</p>
                </div>
                <div style="text-align: center; padding: 1rem;">
                    <p style="color: var(--muted); font-size: 0.9rem; margin: 0;">Menunggu Konfirmasi</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #fbbf24; margin: 0.5rem 0 0 0;">{{ $rentals->where('status', 'pending')->count() }}</p>
                </div>
                <div style="text-align: center; padding: 1rem;">
                    <p style="color: var(--muted); font-size: 0.9rem; margin: 0;">Disetujui</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #10b981; margin: 0.5rem 0 0 0;">{{ $rentals->where('status', 'approved')->count() }}</p>
                </div>
                <div style="text-align: center; padding: 1rem;">
                    <p style="color: var(--muted); font-size: 0.9rem; margin: 0;">Total Bayar</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--accent); margin: 0.5rem 0 0 0;">Rp {{ number_format($rentals->sum('total_price'), 0, ',', '.') }}</p>
                </div>
            </div>

        @else
            <div style="padding: 3rem 2rem; text-align: center;">
                <p style="color: var(--muted); font-size: 1.1rem; margin: 0;">📭 Belum ada riwayat pesanan.</p>
                <p style="color: var(--muted); font-size: 0.95rem; margin: 0.5rem 0 1.5rem 0;">Mulai sewa HP sekarang untuk melihat pesanan Anda di sini.</p>
                <a href="{{ route('pengguna.dashboard') }}" style="padding: 0.75rem 1.5rem; background: var(--accent); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; display: inline-block; transition: background 0.2s;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='var(--accent)'">
                    Sewa HP Sekarang
                </a>
            </div>
        @endif
    </div>

</div>

<style>
    @media (max-width: 768px) {
        table {
            font-size: 0.9rem;
        }
        th, td {
            padding: 0.75rem !important;
        }
        h1 {
            font-size: 1.5rem !important;
        }
    }
</style>
@endsection
