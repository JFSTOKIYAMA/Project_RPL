@extends('layout')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    @if(Auth::guard('pengguna')->check() && Auth::guard('pengguna')->user()->rentals->where('status', 'pending')->count() > 0)
        <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; padding: 1rem; border-radius: 0.75rem; margin-bottom: 2rem; border: none; box-shadow: 0 4px 12px -2px rgba(245, 158, 11, 0.1);">
            <strong style="display: flex; align-items: center; font-size: 1.05rem;"><span style="margin-right: 0.5rem;">⏳</span>Pesanan Sedang Diproses:</strong>
            <p style="margin: 0.5rem 0 0 1.8rem;">Anda memiliki {{ Auth::guard('pengguna')->user()->rentals->where('status', 'pending')->count() }} pesanan HP yang sedang diproses. Silakan tunggu konfirmasi dari admin.</p>
        </div>
    @endif

    @if(session('info'))
        <div style="background: linear-gradient(135deg, #dbeafe 0%, #cffafe 100%); color: #0c4a6e; padding: 1rem; border-radius: 0.75rem; margin-bottom: 2rem; border: none; box-shadow: 0 4px 12px -2px rgba(34, 211, 238, 0.1);">
            <p style="margin: 0;"><span style="margin-right: 0.5rem;">ℹ️</span>{{ session('info') }}</p>
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <h1 style="font-size: 2.25rem; font-weight: 800; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">Dashboard Pengguna</h1>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="color: #64748b; font-weight: 500;">👋 Selamat datang, <strong style="color: #1e293b;">{{ Auth::guard('pengguna')->user()->nama }}</strong></span>
            <form method="POST" action="{{ route('pengguna.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="padding: 0.6rem 1.2rem; background: #ef4444; color: white; border: none; border-radius: 0.5rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.3);">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: 1rem; color: #1e293b;">🔍 Pilih HP untuk Disewa</h2>
        <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
            <a href="#android" style="padding: 0.8rem 1.6rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.4);">🤖 HP Android</a>
            <a href="#iphone" style="padding: 0.8rem 1.6rem; background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 12px -2px rgba(6, 182, 212, 0.4);">🍎 HP iPhone</a>
        </div>
    </div>

    <!-- HP Android -->
    <div id="android" style="margin-bottom: 3rem;">
        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b; display: flex; align-items: center;"><span style="margin-right: 0.5rem;">🤖</span>HP Android Tersedia</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($hpAndroid as $hp)
                <div style="background: #f0fdf4; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(34, 197, 94, 0.08); transition: all 0.3s; border-top: 4px solid #86efac; hover:shadow: 0 20px 25px -5px rgba(34, 197, 94, 0.15);">
                    <h4 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; color: #0f172a;">{{ $hp->brand }} {{ $hp->model }}</h4>
                    <p style="color: #64748b; margin-bottom: 0.75rem; line-height: 1.5;">{{ $hp->description }}</p>
                    <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <p style="font-size: 1.25rem; font-weight: 800; color: #065f46; margin: 0;">💰 Rp {{ number_format($hp->price_per_day ?? 0) }}/hari</p>
                    </div>
                    <a href="{{ route('rentals.create', $hp->id) }}" style="display: inline-block; width: 100%; padding: 0.7rem 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; text-decoration: none; text-align: center; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);">✅ Sewa Sekarang</a>
                </div>
            @empty
                <div style="background: #f0fdf4; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1); text-align: center; color: #94a3b8; grid-column: 1 / -1;">
                    <p style="font-size: 1.1rem;">😔 Belum ada HP Android tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- HP iPhone -->
    <div id="iphone">
        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b; display: flex; align-items: center;"><span style="margin-right: 0.5rem;">🍎</span>HP iPhone Tersedia</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($hpIphone as $hp)
                <div style="background: #f0f9fc; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(6, 182, 212, 0.08); transition: all 0.3s; border-top: 4px solid #a5f3fc; hover:shadow: 0 20px 25px -5px rgba(6, 182, 212, 0.15);">
                    <h4 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; color: #0f172a;">{{ $hp->brand }} {{ $hp->model }}</h4>
                    <p style="color: #64748b; margin-bottom: 0.75rem; line-height: 1.5;">{{ $hp->description }}</p>
                    <div style="background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%); padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <p style="font-size: 1.25rem; font-weight: 800; color: #0c4a6e; margin: 0;">💰 Rp {{ number_format($hp->price_per_day ?? 0) }}/hari</p>
                    </div>
                    <a href="{{ route('rentals.create', $hp->id) }}" style="display: inline-block; width: 100%; padding: 0.7rem 1rem; background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; text-decoration: none; text-align: center; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(6, 182, 212, 0.3);">✅ Sewa Sekarang</a>
                </div>
            @empty
                <div style="background: #f0f9ff; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1); text-align: center; color: #94a3b8; grid-column: 1 / -1;">
                    <p style="font-size: 1.1rem;">😔 Belum ada HP iPhone tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Pesanan (Daftar Terstruktur) -->
</div>
@endsection