@extends('layout')

@section('content')
<div class="container" style="max-width: 1000px; margin: 0 auto; padding: 2rem 1rem;">
    <!-- Status Header -->
    <div style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); padding: 2rem; border-radius: 1rem; margin-bottom: 2rem; text-align: center; color: white; box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);">
        <div style="font-size: 3rem; margin-bottom: 1rem;">⏳</div>
        <h1 style="font-size: 2rem; font-weight: 700; margin: 0 0 0.5rem 0;">Peminjaman Sedang Diproses</h1>
        <p style="font-size: 1.1rem; margin: 0; opacity: 0.95;">Pesanan Anda telah diterima dan sedang menunggu konfirmasi dari admin</p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid #6ee7b7;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Informasi Pengguna -->
    <div style="background: var(--card); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #0f172a;">👤 Informasi Pengguna</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.25rem;">Nama</p>
                <p style="font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0;">{{ $rental->pengguna->nama }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.25rem;">📞 No. Telepon</p>
                <p style="font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0;">{{ $rental->pengguna->nomer_telepon }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.25rem;">📱 Telepon Lain</p>
                <p style="font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0;">{{ $rental->pengguna->telepon_lain ?? '-' }}</p>
            </div>
            <div style="grid-column: 1 / -1;">
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.25rem;">📍 Alamat</p>
                <p style="font-size: 1rem; color: #0f172a; margin: 0;">{{ $rental->pengguna->alamat }}</p>
            </div>
            <div style="grid-column: 1 / -1;">
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.25rem;">KTP</p>
                <p style="font-size: 1rem; color: #0f172a; margin: 0;">{{ $rental->pengguna->ktp }}</p>
            </div>
        </div>
    </div>

    <!-- Detail Pesanan -->
    <div style="background: var(--card); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #0f172a;">📋 Detail Pesanan</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Nama HP</p>
                <p style="font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0;">{{ $rental->hp->brand }} {{ $rental->hp->model }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Tipe</p>
                <p style="display: inline-block; padding: 0.25rem 0.75rem; background: {{ $rental->hp->type === 'android' ? '#a0f0a0' : '#dbeafe' }}; color: {{ $rental->hp->type === 'android' ? '#052e13' : '#042042' }}; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600; margin: 0;">{{ ucfirst($rental->hp->type) }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Tanggal Mulai</p>
                <p style="font-size: 1rem; color: #0f172a; margin: 0;">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Tanggal Selesai</p>
                <p style="font-size: 1rem; color: #0f172a; margin: 0;">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Durasi</p>
                <p style="font-size: 1rem; color: #0f172a; margin: 0;">{{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} hari</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Total Harga</p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--accent); margin: 0;">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
            </div>
            <div>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Status</p>
                <p style="margin: 0;">
                    @php
                        $statusBg = [
                            'pending' => '#fbbf24',
                            'approved' => '#10b981',
                            'rejected' => '#ef4444',
                            'completed' => '#06b6d4'
                        ];
                        $statusText = [
                            'pending' => 'Menunggu Konfirmasi',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'completed' => 'Selesai'
                        ];
                    @endphp
                    <span style="display: inline-block; padding: 0.4rem 0.8rem; background: {{ $statusBg[$rental->status] ?? '#6b7280' }}; color: white; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;">
                        {{ $statusText[$rental->status] ?? ucfirst($rental->status) }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Upload Bukti Transfer -->
    <div style="background: var(--card); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #0f172a;">📄 Bukti Transfer</h3>
        
        @if($rental->bukti_transfer)
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border: 1px solid #6ee7b7;">
                ✓ Bukti transfer telah diunggah
            </div>
            <div style="margin-bottom: 1.5rem;">
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Bukti Transfer Saat Ini:</p>
                <img src="{{ asset('storage/bukti_transfer/' . $rental->bukti_transfer) }}" alt="Bukti Transfer" style="max-width: 100%; max-height: 400px; object-fit: contain; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
            </div>
        @endif

        <form action="{{ route('rentals.upload-bukti', $rental->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display: block; color: #0f172a; font-weight: 600; margin-bottom: 0.5rem;">Pilih File Bukti Transfer</label>
                <input type="file" name="bukti_transfer" accept="image/*" required style="display: block; width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.95rem;">
                <small style="display: block; color: var(--muted); margin-top: 0.5rem;">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal: 2MB</small>
            </div>
            <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 0.95rem;">
                📤 Unggah Bukti Transfer
            </button>
        </form>
    </div>

    <!-- Navigation Buttons -->
    <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap;">
        <a href="{{ route('index') }}" style="padding: 0.75rem 1.5rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; display: inline-block;">
            📋 Lihat Riwayat Pesanan
        </a>
        <a href="{{ route('pengguna.pilih.hp') }}" style="padding: 0.75rem 1.5rem; background: #10b981; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; display: inline-block;">
            ➕ Sewa HP Lain
        </a>
    </div>

</div>

<style>
    @media (max-width: 768px) {
        h1 {
            font-size: 1.5rem !important;
        }
    }
</style>
@endsection
