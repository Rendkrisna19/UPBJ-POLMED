<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permohonan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $userId = Auth::id();

        // 1. STATISTIK KARTU (Real Count)
        $stats = [
            'total'   => Permohonan::where('user_id', $userId)->count(),
            'baru'    => Permohonan::where('user_id', $userId)->where('status', 'Baru')->count(),
            'proses'  => Permohonan::where('user_id', $userId)->where('status', 'Proses')->count(),
            'selesai' => Permohonan::where('user_id', $userId)->where('status', 'Selesai')->count(),
        ];

        // 2. DATA CHART (Permohonan per Bulan tahun ini)
        // Menggunakan raw query untuk efisiensi grouping per bulan
        $chartQuery = Permohonan::select(
                DB::raw('COUNT(id) as count'), 
                DB::raw('MONTH(tanggal) as month')
            )
            ->where('user_id', $userId)
            ->whereYear('tanggal', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        // Normalisasi data chart (isi 0 jika bulan tidak ada data)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $chartQuery[$i] ?? 0;
        }

        // 3. RECENT ACTIVITY (5 Data Terakhir)
        $recent = Permohonan::where('user_id', $userId)
                    ->latest()
                    ->take(5)
                    ->get();

        // Return ke view baru: dashboard/user_analytics.blade.php
        return view('dashboard.user_analytics', compact('stats', 'chartData', 'recent'));
    }
}