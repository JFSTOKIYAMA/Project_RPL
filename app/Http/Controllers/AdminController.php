<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use App\Models\Pengguna;
use App\Models\Rental;
use App\Models\RentalHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalHp = Hp::count();
        $totalPengguna = Pengguna::count();
        $hpAndroid = Hp::where('type', 'android')->count();
        $hpIphone = Hp::where('type', 'iphone')->count();

        $recentHp = Hp::latest()->take(5)->get();
        $recentPengguna = Pengguna::latest()->take(5)->get();
        $allPengguna = Pengguna::paginate(10);
        
        // Ambil data rental pending
        $pendingRentals = Rental::where('status', 'pending')->with(['pengguna', 'hp'])->latest()->get();

        // Financial Report
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        
        // Get selected month from request
        $selectedMonth = $request->get('month', $currentMonth);
        $selectedMonth = (int)$selectedMonth;
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = $currentMonth;
        }
        
        // Pendapatan bulan ini (hanya approved dan completed)
        $monthlyRevenue = Rental::whereIn('status', ['approved', 'completed'])
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('total_price');
        
        // Pendapatan tahun ini
        $yearlyRevenue = Rental::whereIn('status', ['approved', 'completed'])
            ->whereYear('created_at', $currentYear)
            ->sum('total_price');
        
        // Total pendapatan sepanjang masa
        $totalRevenue = Rental::whereIn('status', ['approved', 'completed'])
            ->sum('total_price');
        
        // Pendapatan per bulan dalam tahun ini (untuk chart)
        $monthlyRevenueByMonth = [];
        for ($month = 1; $month <= 12; $month++) {
            $revenue = Rental::whereIn('status', ['approved', 'completed'])
                ->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->sum('total_price');
            $monthlyRevenueByMonth[$month] = $revenue;
        }

        // Data rentals untuk bulan yang dipilih
        $monthlyRentals = Rental::whereIn('status', ['approved', 'completed'])
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $selectedMonth)
            ->with(['pengguna', 'hp'])
            ->latest()
            ->get();

        // Pendapatan untuk bulan terpilih
        $selectedMonthRevenue = Rental::whereIn('status', ['approved', 'completed'])
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $selectedMonth)
            ->sum('total_price');

        return view('admin.dashboard', compact('totalHp', 'totalPengguna', 'hpAndroid', 'hpIphone', 'recentHp', 'recentPengguna', 'allPengguna', 'pendingRentals', 'monthlyRevenue', 'yearlyRevenue', 'totalRevenue', 'monthlyRevenueByMonth', 'selectedMonth', 'monthlyRentals', 'selectedMonthRevenue'));
    }

    public function approveRental($rental_id)
    {
        $rental = Rental::findOrFail($rental_id);
        $oldStatus = $rental->status;
        $rental->update(['status' => 'approved']);

        // Log approval to history
        RentalHistory::create([
            'rental_id' => $rental->id,
            'action' => 'approved',
            'notes' => 'Peminjaman disetujui oleh admin',
            'old_status' => $oldStatus,
            'new_status' => 'approved',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Peminjaman telah disetujui!');
    }

    public function rejectRental($rental_id)
    {
        $rental = Rental::findOrFail($rental_id);
        $oldStatus = $rental->status;
        $rental->update(['status' => 'rejected']);

        // Log rejection to history
        RentalHistory::create([
            'rental_id' => $rental->id,
            'action' => 'rejected',
            'notes' => 'Peminjaman ditolak oleh admin',
            'old_status' => $oldStatus,
            'new_status' => 'rejected',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Peminjaman telah ditolak!');
    }
}