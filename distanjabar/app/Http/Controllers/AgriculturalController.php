<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgriculturalController extends Controller
{
    public function index()
    {
        $regencies = \App\Models\Regency::all();

        $stats = [
            'total_sawah' => $regencies->sum('sawah_area'),
            'total_penyuluh' => $regencies->sum('penyuluh_count'),
            'total_popt' => $regencies->sum('popt_count'),
            'total_pbt' => $regencies->sum('pbt_count'),
            'total_pupuk' => $regencies->sum('fertilizer_amount'),
            'total_irigasi' => $regencies->sum('irrigation_count'),
        ];

        return view('dashboard', compact('regencies', 'stats'));
    }

    public function admin()
    {
        $regencies = \App\Models\Regency::all();
        return view('admin.dashboard', compact('regencies'));
    }
}
