<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permohonan;

class PermohonanController extends Controller
{
    // 1. TAMPILKAN DAFTAR PERMOHONAN MASUK (Status: BARU)
    public function index()
    {
        // Admin hanya perlu melihat yang statusnya 'Baru' untuk divalidasi
        // Atau bisa lihat semua tapi diurutkan yang 'Baru' paling atas
        $data = Permohonan::where('status', 'Baru')
                    ->with(['user', 'items']) // Load relasi User & Item
                    ->latest()
                    ->paginate(10);

        return view('admin.permohonan.index', compact('data'));
    }

    // 2. LOGIC SETUJUI (Ubah Status -> PROSES)
    public function approve($id)
    {
        $permohonan = Permohonan::findOrFail($id);
        
        // Ubah status jadi Proses
        $permohonan->status = 'Proses';
        $permohonan->save();

        // Data ini otomatis akan HILANG dari menu ini, dan MUNCUL di menu PEKERJAAN
        return back()->with('success', 'Permohonan disetujui! Data dipindahkan ke menu Pekerjaan.');
    }

    // 3. LOGIC TOLAK (Ubah Status -> DITOLAK)
    public function reject($id)
    {
        $permohonan = Permohonan::findOrFail($id);
        
        $permohonan->status = 'Ditolak';
        $permohonan->save();

        return back()->with('error', 'Permohonan ditolak.');
    }
}