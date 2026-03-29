<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use App\Models\Rental;
use App\Models\RentalHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function create($hp_id)
    {
        \Log::info('RentalController@create called with hp_id: ' . $hp_id);
        try {
            $hp = Hp::findOrFail($hp_id);
            \Log::info('HP found: ' . $hp->brand . ' ' . $hp->model);
            return view('Pengguna.rental.create', compact('hp'));
        } catch (\Exception $e) {
            \Log::error('Error in RentalController@create: ' . $e->getMessage());
            abort(500, 'HP tidak ditemukan');
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'hp_id' => 'required|exists:hps,id',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after:start_date',
                'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $hp = Hp::findOrFail($request->hp_id);
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            $days = $startDate->diffInDays($endDate) + 1; // inklusif
            $totalPrice = $hp->price_per_day * $days;

            $data = [
                'hp_id' => $request->hp_id,
                'pengguna_id' => Auth::guard('pengguna')->id(),
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ];

            // Upload bukti transfer jika ada
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('bukti_transfer', $filename, 'public');
                $data['bukti_transfer'] = $filename;
            }

            $rental = Rental::create($data);
            
            \Log::info('Rental created successfully: ID=' . $rental->id);

            // Log rental creation to history
            RentalHistory::create([
                'rental_id' => $rental->id,
                'action' => 'created',
                'notes' => 'Pesanan dibuat oleh pengguna',
                'new_status' => 'pending',
            ]);
            
            \Log::info('Redirecting to rentals.processing with rental_id: ' . $rental->id);

            return redirect()->route('rentals.processing', $rental->id)->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti transfer untuk mempercepat proses.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in RentalController@store: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error in RentalController@store: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            abort(500, 'Failed to create rental: ' . $e->getMessage());
        }
    }

    public function history()
    {
        // Menampilkan halaman riwayat pesanan secara publik
        // Tampilkan semua rental beserta relasi pengguna dan HP
        try {
            $rentals = Rental::with(['pengguna', 'hp'])->orderBy('created_at', 'desc')->get();
            return view('Pengguna.rental.history', compact('rentals'));
        } catch (\Exception $e) {
            \Log::error('RentalController@history error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return abort(500, 'Error loading history');
        }
    }

    public function processing($rental_id)
    {
        $rental = Rental::findOrFail($rental_id);
        
        // Pastikan pengguna hanya bisa melihat rental mereka sendiri
        if ($rental->pengguna_id !== Auth::guard('pengguna')->id()) {
            abort(403, 'Unauthorized');
        }

        return view('Pengguna.rental.processing', compact('rental'));
    }

    public function uploadBuktiTransfer(Request $request, $rental_id)
    {
        $rental = Rental::findOrFail($rental_id);
        
        // Pastikan pengguna hanya bisa upload untuk rental mereka sendiri
        if ($rental->pengguna_id !== Auth::guard('pengguna')->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            // Hapus file lama jika ada
            if ($rental->bukti_transfer) {
                $oldFile = storage_path('app/public/bukti_transfer/' . $rental->bukti_transfer);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            // Upload file baru
            $file = $request->file('bukti_transfer');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('bukti_transfer', $filename, 'public');
            
            $rental->update(['bukti_transfer' => $filename]);

            // Log bukti transfer upload to history
            RentalHistory::create([
                'rental_id' => $rental->id,
                'action' => 'bukti_uploaded',
                'notes' => 'Bukti transfer diunggah oleh pengguna',
                'new_status' => $rental->status,
            ]);
        }

        return redirect()->route('rentals.processing', $rental->id)
            ->with('success', 'Bukti transfer berhasil diunggah!');
    }
}
