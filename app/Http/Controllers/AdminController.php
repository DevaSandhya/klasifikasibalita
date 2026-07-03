<?php

namespace App\Http\Controllers;

use App\Models\Balita;

class AdminController extends Controller
{
    public function index()
    {
        // total seluruh data balita
        $totalBalita = Balita::count();

        // jumlah data per tahun
        $dataPerTahun = Balita::selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalBalita',
                'dataPerTahun'
            )
        );
    }
}