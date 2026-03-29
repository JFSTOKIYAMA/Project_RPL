@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color: #0f172a;">Dashboard Admin</h1>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="padding: 0.5rem 1rem; background: #dc2626; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;">Logout</button>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div style="background: linear-gradient(135deg, #ede9fe 0%, #f3e8ff 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(168, 85, 247, 0.1); color: #7c3aed;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #6d28d9; margin-bottom: 0.5rem;">Total HP</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #7c3aed;">{{ $totalHp }}</p>
        </div>
        <div style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(236, 72, 153, 0.1); color: #ec4899;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #be185d; margin-bottom: 0.5rem;">Total Pengguna</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #ec4899;">{{ $totalPengguna }}</p>
        </div>
        <div style="background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(34, 211, 238, 0.1); color: #0891b2;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #0c4a6e; margin-bottom: 0.5rem;">HP Android</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #0891b2;">{{ $hpAndroid }}</p>
        </div>
        <div style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(34, 197, 94, 0.1); color: #059669;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #065f46; margin-bottom: 0.5rem;">HP iPhone</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #059669;">{{ $hpIphone }}</p>
        </div>
    </div>

    <!-- Financial Report Section -->
    <div style="margin-bottom: 3rem;">
        <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b;">💰 Laporan Keuangan</h2>
        
        <!-- Revenue Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <!-- Pendapatan Bulan Ini -->
            <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(217, 119, 6, 0.15); border-left: 4px solid #f59e0b;">
                <h3 style="font-size: 0.95rem; font-weight: 600; color: #92400e; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Pendapatan Bulan Ini</h3>
                <p style="font-size: 2rem; font-weight: 700; color: #b45309; margin: 0;">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                <small style="color: #a16207; margin-top: 0.5rem; display: block;">{{ \Carbon\Carbon::now()->format('F Y') }}</small>
            </div>

            <!-- Pendapatan Tahun Ini -->
            <div style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(3, 102, 214, 0.15); border-left: 4px solid #3b82f6;">
                <h3 style="font-size: 0.95rem; font-weight: 600; color: #0c4a6e; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Pendapatan Tahun Ini</h3>
                <p style="font-size: 2rem; font-weight: 700; color: #1e40af; margin: 0;">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</p>
                <small style="color: #1e3a8a; margin-top: 0.5rem; display: block;">{{ \Carbon\Carbon::now()->year }}</small>
            </div>

            <!-- Total Pendapatan -->
            <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.15); border-left: 4px solid #10b981;">
                <h3 style="font-size: 0.95rem; font-weight: 600; color: #065f46; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Keuntungan</h3>
                <p style="font-size: 2rem; font-weight: 700; color: #059669; margin: 0;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <small style="color: #047857; margin-top: 0.5rem; display: block;">Sepanjang Masa</small>
            </div>
        </div>

        <!-- Monthly Revenue Chart -->
        <div style="background: white; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b;">📊 Pendapatan Per Bulan ({{ \Carbon\Carbon::now()->year }})</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); gap: 0.75rem; margin-bottom: 2rem;">
                @php
                    $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    $maxRevenue = max($monthlyRevenueByMonth);
                @endphp
                
                @foreach($monthlyRevenueByMonth as $month => $revenue)
                    @php
                        $percentage = $maxRevenue > 0 ? ($revenue / $maxRevenue) * 100 : 0;
                        $isSelected = $month == $selectedMonth;
                    @endphp
                    <a href="{{ route('admin.dashboard', ['month' => $month]) }}" style="text-decoration: none; cursor: pointer;">
                        <div style="text-align: center; padding: 0.5rem; border-radius: 0.5rem; transition: all 0.3s; background: {{ $isSelected ? '#e0e7ff' : 'transparent' }}; border: 2px solid {{ $isSelected ? '#3b82f6' : 'transparent' }};">
                            <div style="height: 150px; background: #f1f5f9; border-radius: 0.5rem; display: flex; align-items: flex-end; justify-content: center; position: relative; margin-bottom: 0.5rem; overflow: hidden;">
                                <div style="height: {{ $percentage }}%; width: 100%; background: linear-gradient(180deg, {{ $isSelected ? '#2563eb' : '#3b82f6' }} 0%, {{ $isSelected ? '#1d4ed8' : '#1d4ed8' }} 100%); border-radius: 0.25rem 0.25rem 0 0; transition: all 0.3s;" title="Rp {{ number_format($revenue, 0, ',', '.') }}"></div>
                            </div>
                            <p style="margin: 0; font-size: 0.85rem; font-weight: {{ $isSelected ? '700' : '600' }}; color: {{ $isSelected ? '#1d4ed8' : '#1e293b' }};">{{ $monthNames[$month - 1] }}</p>
                            <small style="color: #64748b; font-size: 0.75rem;">Rp {{ number_format($revenue / 1000000, 1) }}jt</small>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Detail Rentals untuk bulan terpilih -->
            @php
                $monthNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            @endphp
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e2e8f0;">
                <h4 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem; color: #1e293b;">📋 Detail Transaksi - {{ $monthNames[$selectedMonth] }} {{ \Carbon\Carbon::now()->year }}</h4>
                <p style="color: #64748b; margin-bottom: 1rem;">Total Pendapatan: <strong style="color: #3b82f6; font-size: 1.1rem;">Rp {{ number_format($selectedMonthRevenue, 0, ',', '.') }}</strong></p>
                
                @if($monthlyRentals->count() > 0)
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                    <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Pengguna</th>
                                    <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">HP</th>
                                    <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Tgl Mulai</th>
                                    <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Tgl Selesai</th>
                                    <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Status</th>
                                    <th style="padding: 0.75rem; text-align: right; font-weight: 700; color: #1e293b;">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyRentals as $rental)
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td style="padding: 0.75rem; color: #0f172a;">{{ $rental->pengguna ? $rental->pengguna->nama : '-' }}</td>
                                        <td style="padding: 0.75rem; color: #0f172a;">{{ $rental->hp ? ($rental->hp->brand . ' ' . $rental->hp->model) : '-' }}</td>
                                        <td style="padding: 0.75rem; color: #475569;">{{ $rental->start_date ? \Carbon\Carbon::parse($rental->start_date)->format('d M Y') : '-' }}</td>
                                        <td style="padding: 0.75rem; color: #475569;">{{ $rental->end_date ? \Carbon\Carbon::parse($rental->end_date)->format('d M Y') : '-' }}</td>
                                        <td style="padding: 0.75rem;">
                                            <span style="display: inline-block; padding: 0.35rem 0.75rem; background: {{ $rental->status === 'approved' ? '#d1fae5' : '#dbeafe' }}; color: {{ $rental->status === 'approved' ? '#065f46' : '#0c4a6e' }}; border-radius: 0.375rem; font-weight: 700; font-size: 0.875rem;">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                        </td>
                                        <td style="padding: 0.75rem; text-align: right; color: #3b82f6; font-weight: 700;">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="padding: 1.5rem; background: #f0f9ff; border-radius: 0.5rem; text-align: center; border-left: 4px solid #3b82f6;">
                        <p style="color: #0c4a6e; margin: 0;">Tidak ada transaksi untuk {{ $monthNames[$selectedMonth] }} {{ \Carbon\Carbon::now()->year }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent HP and Pengguna -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Recent HP -->
        <div style="background: linear-gradient(to bottom, #f0fdf4, #f0fdf4); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(34, 197, 94, 0.08); border-left: 4px solid #86efac;">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; color: #1e293b;">📱 HP Terbaru</h3>
            <ul style="list-style: none; padding: 0;">
                @forelse($recentHp as $hp)
                    <li style="padding: 0.75rem; border-bottom: 1px solid #e2e8f0; hover:background: #f1f5f9; transition: background 0.2s;">
                        <strong style="color: #0f172a; display: block;">{{ $hp->brand }} {{ $hp->model }}</strong>
                        <small style="color: #64748b; display: block; margin-top: 0.25rem;">
                            <span style="display: inline-block; padding: 0.25rem 0.5rem; background: {{ $hp->type === 'android' ? '#d1fae5' : '#dbeafe' }}; color: {{ $hp->type === 'android' ? '#065f46' : '#0c4a6e' }}; border-radius: 0.25rem; font-weight: 600; margin-right: 0.5rem;">{{ ucfirst($hp->type) }}</span>
                            Rp {{ number_format($hp->price_per_day ?? 0) }}/hari
                        </small>
                    </li>
                @empty
                    <li style="color: #94a3b8; padding: 1rem; text-align: center;">Belum ada HP yang ditambahkan.</li>
                @endforelse
            </ul>
        </div>

        <!-- Recent Pengguna -->
        <div style="background: linear-gradient(to bottom, #fdf2f8, #fdf2f8); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(236, 72, 153, 0.08); border-left: 4px solid #fbcfe8;">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; color: #1e293b;">👥 Pengguna Terbaru</h3>
            <ul style="list-style: none; padding: 0;">
                @forelse($recentPengguna as $pengguna)
                    <li style="padding: 0.75rem; border-bottom: 1px solid #e2e8f0;">
                        <strong style="color: #0f172a; display: block;">{{ $pengguna->nama }}</strong>
                        <small style="color: #64748b; display: block; margin-top: 0.25rem;">📍 {{ $pengguna->alamat }}</small>
                    </li>
                @empty
                    <li style="color: #94a3b8; padding: 1rem; text-align: center;">Belum ada pengguna yang terdaftar.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Pengguna Management -->
    <div style="margin-top: 3rem; background: white; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">⚙️ Kelola HP</h3>
            <div>
                <a href="{{ route('hp.manage') }}" style="padding: 0.6rem 1.2rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; margin-right: 0.5rem; transition: background 0.2s;">📋 Lihat Semua</a>
                <a href="{{ route('hp.create.android') }}" style="padding: 0.6rem 1.2rem; background: #10b981; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; margin-right: 0.5rem; transition: background 0.2s;">+ Android</a>
                <a href="{{ route('hp.create.iphone') }}" style="padding: 0.6rem 1.2rem; background: #06b6d4; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; transition: background 0.2s;">+ iPhone</a>
            </div>
        </div>

        @if($recentHp->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(to right, #f0f9ff, #f0fdf4); border-bottom: 2px solid #3b82f6;">
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Gambar</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Brand</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Model</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Tipe</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Harga/Hari</th>
                            <th style="padding: 0.75rem; text-align: center; font-weight: 700; color: #1e293b;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentHp as $hp)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s; hover: background: #f8fafc;">
                                <td style="padding: 0.75rem;">
                                    @if($hp->image)
                                        <img src="{{ asset('storage/' . $hp->image) }}" alt="{{ $hp->brand }} {{ $hp->model }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.375rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    @else
                                        <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #9ca3af;">No img</div>
                                    @endif
                                </td>
                                <td style="padding: 0.75rem; color: #0f172a; font-weight: 500;">{{ $hp->brand }}</td>
                                <td style="padding: 0.75rem; color: #0f172a; font-weight: 500;">{{ $hp->model }}</td>
                                <td style="padding: 0.75rem;">
                                    <span style="display: inline-block; padding: 0.35rem 0.75rem; background: {{ $hp->type === 'android' ? '#d1fae5' : '#cffafe' }}; color: {{ $hp->type === 'android' ? '#065f46' : '#0c4a6e' }}; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 700;">{{ ucfirst($hp->type) }}</span>
                                </td>
                                <td style="padding: 0.75rem; color: #3b82f6; font-weight: 700;">Rp {{ number_format($hp->price_per_day ?? 0) }}</td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <a href="{{ route('hp.edit', $hp->id) }}" style="color: #f59e0b; text-decoration: none; margin-right: 0.5rem; font-weight: 600; transition: color 0.2s;">✏️ Edit</a>
                                    <form method="POST" action="{{ route('hp.destroy', $hp->id) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="color: #ef4444; background: none; border: none; text-decoration: none; cursor: pointer; font-size: 0.875rem; font-weight: 600; transition: color 0.2s;" onclick="return confirm('Apakah Anda yakin ingin menghapus HP ini?')">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: #94a3b8; text-align: center; padding: 1.5rem 0;">Belum ada HP yang ditambahkan.</p>
        @endif
    </div>

    <!-- Pengguna Management -->
    <div style="margin-top: 3rem; background: white; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">👤 Kelola Pengguna</h3>
            <div>
                <a href="{{ route('pengguna.index') }}" style="padding: 0.6rem 1.2rem; background: #8b5cf6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; margin-right: 0.5rem; transition: background 0.2s;">📋 Lihat Semua</a>
                <a href="{{ route('pengguna.create') }}" style="padding: 0.6rem 1.2rem; background: #ec4899; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; transition: background 0.2s;">➕ Tambah Pengguna</a>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(to right, #fdf2f8, #fef3f8); border-bottom: 2px solid #ec4899;">
                        <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Nama</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Alamat</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">No. Telepon</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Telepon Lain</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">KTP</th>
                        <th style="padding: 0.75rem; text-align: center; font-weight: 700; color: #1e293b;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allPengguna as $pengguna)
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;">
                            <td style="padding: 0.75rem; color: #0f172a; font-weight: 500;">{{ $pengguna->nama }}</td>
                            <td style="padding: 0.75rem; color: #475569;">{{ $pengguna->alamat }}</td>
                            <td style="padding: 0.75rem; color: #475569;">{{ $pengguna->nomer_telepon }}</td>
                            <td style="padding: 0.75rem; color: #475569;">{{ $pengguna->telepon_lain }}</td>
                            <td style="padding: 0.75rem;">
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; background: #f3e8ff; color: #6b21a8; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 600;">{{ $pengguna->ktp }}</span>
                            </td>
                            <td style="padding: 0.75rem; text-align: center;">
                                <a href="{{ route('pengguna.show', $pengguna) }}" style="color: #3b82f6; text-decoration: none; margin-right: 0.5rem; font-weight: 600;">👁️ Lihat</a>
                                <a href="{{ route('pengguna.edit', $pengguna) }}" style="color: #f59e0b; text-decoration: none; margin-right: 0.5rem; font-weight: 600;">✏️ Edit</a>
                                <form method="POST" action="{{ route('pengguna.destroy', $pengguna) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: #ef4444; background: none; border: none; text-decoration: none; cursor: pointer; font-weight: 600;" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 1rem; text-align: center; color: #94a3b8;">Belum ada pengguna yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($allPengguna->hasPages())
            <div style="margin-top: 1.5rem; text-align: center;">
                {{ $allPengguna->links() }}
            </div>
        @endif
    </div>

    <!-- Rental Management (Pending) -->
    <div style="margin-top: 3rem; background: white; padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.08);">
        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">📦 Kelola Peminjaman</h3>

        @if($pendingRentals->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(to right, #fef3c7, #fed7aa); border-bottom: 2px solid #f59e0b;">
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Pengguna</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">HP</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Tanggal Mulai</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Tanggal Selesai</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Total Harga</th>
                            <th style="padding: 0.75rem; text-align: left; font-weight: 700; color: #1e293b;">Status</th>
                            <th style="padding: 0.75rem; text-align: center; font-weight: 700; color: #1e293b;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingRentals as $rental)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;">
                                <td style="padding: 0.75rem; color: #0f172a; font-weight: 500;">{{ $rental->pengguna ? $rental->pengguna->nama : '-' }}</td>
                                <td style="padding: 0.75rem; color: #0f172a; font-weight: 500;">{{ $rental->hp ? ($rental->hp->brand . ' ' . $rental->hp->model) : '-' }}</td>
                                <td style="padding: 0.75rem; color: #475569;">{{ $rental->start_date ? \Carbon\Carbon::parse($rental->start_date)->format('d M Y') : '-' }}</td>
                                <td style="padding: 0.75rem; color: #475569;">{{ $rental->end_date ? \Carbon\Carbon::parse($rental->end_date)->format('d M Y') : '-' }}</td>
                                <td style="padding: 0.75rem; color: #f59e0b; font-weight: 700;">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td style="padding: 0.75rem;">
                                    <span style="display: inline-block; padding: 0.35rem 0.75rem; background: #fef08a; color: #854d0e; border-radius: 0.375rem; font-weight: 700; font-size: 0.875rem;">
                                        ⏳ {{ ucfirst($rental->status) }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <form method="POST" action="{{ route('rentals.approve', $rental->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="padding: 0.35rem 0.75rem; background: #10b981; color: white; border: none; border-radius: 0.35rem; cursor: pointer; font-weight: 700; font-size: 0.875rem; margin-right: 0.5rem; transition: background 0.2s;">✅ Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('rentals.reject', $rental->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="padding: 0.35rem 0.75rem; background: #ef4444; color: white; border: none; border-radius: 0.35rem; cursor: pointer; font-weight: 700; font-size: 0.875rem; transition: background 0.2s;" onclick="return confirm('Apakah Anda yakin menolak peminjaman ini?')">❌ Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #94a3b8; background: #f8fafc; border-radius: 0.5rem; border-left: 4px solid #10b981;">
                <p style="margin: 0;">✨ Tidak ada peminjaman yang menunggu persetujuan</p>
            </div>
        @endif
    </div>
@endsection