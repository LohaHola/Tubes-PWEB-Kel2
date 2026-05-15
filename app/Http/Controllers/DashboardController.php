<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $harian = Sale::whereDate('tanggal', today())->sum('jumlah_terjual');

        $mingguan = Sale::whereBetween('tanggal', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->sum('jumlah_terjual');

        $bulanan = Sale::whereMonth('tanggal', now()->month)
                    ->sum('jumlah_terjual');

        return view('admin.dashboard', compact('harian', 'mingguan', 'bulanan'));
    }
}
