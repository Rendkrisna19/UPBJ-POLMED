<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permohonan; // Pastikan Model Permohonan di-import

class DashboardController extends Controller
{
    public function index()
    {
        // 1. STATISTIK RINGKAS (Untuk Kartu Dashboard)
        $stats = [
            'total_masuk' => Permohonan::count(),
            'perlu_diproses' => Permohonan::where('status', 'Baru')->count(),
            'sedang_dikerjakan' => Permohonan::where('status', 'Proses')->count(),
            'selesai' => Permohonan::where('status', 'Selesai')->count(),
        ];

        // 2. DATA TABEL TERBARU (5 Data Terakhir)
        $terbaru = Permohonan::with('user') // Load relasi user agar nama unit muncul
                    ->latest()
                    ->take(5)
                    ->get();

        // 3. CHART DATA (Total Permohonan per Bulan Tahun Ini)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = Permohonan::whereYear('tanggal', date('Y'))
                            ->whereMonth('tanggal', $i)
                            ->count();
        }

        return view('dashboards.admin', compact('stats', 'terbaru', 'chartData'));
    }
}