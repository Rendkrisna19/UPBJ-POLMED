<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permohonan;

class PekerjaanController extends Controller
{
    // Menampilkan Daftar Pekerjaan (Status: PROSES)
    public function index()
    {
        // Admin melihat semua data yang statusnya 'Proses' (Sedang dikerjakan)
        // Jika ingin melihat semua, hapus where status
        $data = Permohonan::where('status', 'Proses')
                    ->with(['user', 'items']) // Load relasi user & item
                    ->latest()
                    ->paginate(10);

        // Arahkan ke folder view khusus admin
        return view('admin.pekerjaan.index', compact('data'));
    }

    // Update Status (Misal tombol "Selesai")
    public function updateStatus(Request $request, $id)
    {
        $permohonan = Permohonan::findOrFail($id);
        
        // Update status menjadi Selesai (Realisasi)
        $permohonan->status = 'Selesai';
        $permohonan->save();

        return back()->with('success', 'Status pekerjaan berhasil diperbarui menjadi Selesai.');
    }
}