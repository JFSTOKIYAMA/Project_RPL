<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenggunaDashboardController extends Controller
{
    public function dashboard()
    {
        $hpAndroid = Hp::where('type', 'android')->get();
        $hpIphone = Hp::where('type', 'iphone')->get();

        // Debug: Uncomment untuk melihat data
        // dd($hpAndroid, $hpIphone);

        return view('Pengguna.dashboard', compact('hpAndroid', 'hpIphone'));
    }
}