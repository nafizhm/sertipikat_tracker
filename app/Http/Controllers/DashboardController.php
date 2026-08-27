<?php

namespace App\Http\Controllers;

use App\Models\LokasiPihak;
use App\Models\Sertipikat;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'totalSertipikat' => Sertipikat::query()->count(),
            'posisiSertipikat' => LokasiPihak::query()->withCount('sertipikats')->orderBy('nama')->get(),
            'belumDitentukan' => Sertipikat::query()->whereNull('lokasi_pihak_id')->count(),
        ]);
    }
}
