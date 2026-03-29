@extends('layout')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <h1 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">🏪 Sewa HP Mudah</h1>
        <div>
            @if(Auth::guard('pengguna')->check())
                <span style="color: #64748b; margin-right: 1rem; font-weight: 500;">👤 {{ Auth::guard('pengguna')->user()->nama }}</span>
                <form method="POST" action="{{ route('pengguna.logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; border-radius: 0.5rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.3);">🚪 Logout</button>
                </form>
            @else
                <a href="{{ route('pengguna.login') }}" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; margin-right: 0.5rem; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3); display: inline-block;">🔐 Login</a>
                <a href="{{ route('pengguna.register') }}" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3); display: inline-block;">✍️ Register</a>
            @endif
        </div>
    </div>

    <!-- Pilih HP Section -->
    <div style="margin-bottom: 3rem;">
        <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem; color: #1e293b;">🔍 Pilih Jenis HP</h2>
        <p style="color: #64748b; margin-bottom: 2rem; font-size: 1.05rem;">Silakan pilih tipe HP yang ingin disewa</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <a href="{{ Auth::guard('pengguna')->check() ? route('hp.index.android') : route('pengguna.login') }}" 
               style="background: #f0fdf4; padding: 2.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(34, 197, 94, 0.08); text-decoration: none; color: inherit; transition: all 0.3s; border: 2px solid transparent; border-top: 4px solid #86efac; hover: transform: translateY(-8px); hover: box-shadow: 0 20px 25px -5px rgba(34, 197, 94, 0.15);">
                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                    <span style="font-size: 3rem; margin-right: 1rem;">🤖</span>
                    <div>
                        <h3 style="font-size: 1.75rem; font-weight: 800; margin: 0; color: #0f172a;">Android</h3>
                    </div>
                </div>
                <p style="color: #64748b; margin: 0; line-height: 1.6; font-weight: 500;">Samsung, Oppo, Vivo, Xiaomi, dan banyak lagi</p>
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #e2e8f0;">
                    <span style="display: inline-block; background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 700; font-size: 0.9rem;">👉 Lihat Koleksi Android</span>
                </div>
            </a>

            <a href="{{ Auth::guard('pengguna')->check() ? route('hp.index.iphone') : route('pengguna.login') }}" 
               style="background: #f0f9fc; padding: 2.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(6, 182, 212, 0.08); text-decoration: none; color: inherit; transition: all 0.3s; border: 2px solid transparent; border-top: 4px solid #a5f3fc; hover: transform: translateY(-8px); hover: box-shadow: 0 20px 25px -5px rgba(6, 182, 212, 0.15);">
                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                    <span style="font-size: 3rem; margin-right: 1rem;">🍎</span>
                    <div>
                        <h3 style="font-size: 1.75rem; font-weight: 800; margin: 0; color: #0f172a;">iPhone</h3>
                    </div>
                </div>
                <p style="color: #64748b; margin: 0; line-height: 1.6; font-weight: 500;">iPhone X, 11, 12, 13, 14, 15, dan terbaru</p>
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #e2e8f0;">
                    <span style="display: inline-block; background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%); color: #0c4a6e; padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 700; font-size: 0.9rem;">👉 Lihat Koleksi iPhone</span>
                </div>
            </a>
        </div>
    </div>

    @if(Auth::guard('pengguna')->check())
    <!-- Riwayat Pesanan Section -->
    <div style="margin-top: 3rem;">
        <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1.5rem; color: #1e293b; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">📋 Riwayat Pesanan</h2>
        
        @if(isset($rentals) && $rentals->count() > 0)
            <div style="overflow-x: auto; background: #f8fafc; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-bottom: 2px solid #3b82f6;">
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">No</th>
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">HP</th>
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">Tanggal Mulai</th>
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">Tanggal Selesai</th>
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">Status</th>
                            <th style="padding: 1.2rem; text-align: left; color: #1e293b; font-weight: 800;">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentals as $key => $rental)
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;">
                            <td style="padding: 1rem; color: #64748b; font-weight: 600;">{{ $key + 1 }}</td>
                            <td style="padding: 1rem; color: #0f172a; font-weight: 600;">{{ $rental->hp->brand ?? '-' }} {{ $rental->hp->model ?? '-' }}</td>
                            <td style="padding: 1rem; color: #475569;">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                            <td style="padding: 1rem; color: #475569;">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</td>
                            <td style="padding: 1rem;">
                                @php
                                    $status_styles = [
                                        'pending' => ['bg' => 'linear-gradient(135deg, #fef3c7 0%, #fcd34d 100%)', 'color' => '#92400e', 'icon' => '⏳'],
                                        'approved' => ['bg' => 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)', 'color' => '#065f46', 'icon' => '✅'],
                                        'rejected' => ['bg' => 'linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%)', 'color' => '#7f1d1d', 'icon' => '❌'],
                                        'completed' => ['bg' => 'linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%)', 'color' => '#4c1d95', 'icon' => '🎉']
                                    ];
                                    $style = $status_styles[$rental->status] ?? ['bg' => '#e5e7eb', 'color' => '#6b7280', 'icon' => '•'];
                                @endphp
                                <span style="background: {{ $style['bg'] }}; color: {{ $style['color'] }}; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.9rem; font-weight: 700;">
                                    {{ $style['icon'] }} {{ ucfirst($rental->status) }}
                                </span>
                            </td>
                            <td style="padding: 1rem; color: #3b82f6; font-weight: 800;">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); padding: 3rem 2rem; border-radius: 0.75rem; text-align: center; border-left: 4px solid #86efac; box-shadow: 0 4px 12px -2px rgba(34, 197, 94, 0.1);">
                <p style="font-size: 1.1rem; color: #166534; margin: 0; font-weight: 600;">😔 Belum ada riwayat pesanan</p>
                <p style="color: #22c55e; margin-top: 0.5rem;">Mulai sewa HP sekarang dan nikmati pengalaman yang menyenangkan!</p>
            </div>
        @endif
    </div>
    @endif
</div>
@endsection