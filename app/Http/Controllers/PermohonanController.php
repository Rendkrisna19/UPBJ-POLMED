<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\ItemPermohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{
    // READ: Menampilkan Daftar Permohonan Saya
    public function index()
    {
        $user = Auth::user();
        
        $query = Permohonan::with('items');

        if ($user->role == 'user') {
            $query->where('user_id', $user->id);
        }

        $riwayat = $query->latest()->paginate(10);

        return view('permohonan.index', compact('riwayat'));
    }

    // CREATE: Menyimpan Data (Header + Detail Item)
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file_pdf' => 'required|mimes:pdf|max:2048', // Max 2MB
            'items' => 'required|array|min:1',
            'items.*.nama' => 'required|string',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            // Custom Error Messages (Opsional, agar pesan error lebih enak dibaca)
            'file_pdf.required' => 'File dokumen wajib diunggah.',
            'file_pdf.mimes' => 'Format file harus PDF.',
            'file_pdf.max' => 'Ukuran file maksimal 2MB.',
            'items.required' => 'Daftar barang tidak boleh kosong.',
            'items.min' => 'Minimal harus ada 1 barang.',
        ]);

        try {
            DB::beginTransaction(); // Mulai Transaksi Database

            // 2. Upload File Real
            $filePath = null;
            if ($request->hasFile('file_pdf')) {
                // Simpan ke folder storage/app/public/dokumen
                $filePath = $request->file('file_pdf')->store('dokumen', 'public');
            }

            // 3. Simpan Header (tb_permohonans)
            $permohonan = Permohonan::create([
                'user_id' => Auth::id(),
                'unit_id' => Auth::user()->unit_id ?? 1, // Pastikan ada fallback atau kolom di table users
                'judul' => $request->judul,
                'tanggal' => $request->tanggal,
                'file_pdf' => $filePath,
                'status' => 'Baru',
            ]);

            // 4. Simpan Detail Item (Looping array dari Form)
            foreach ($request->items as $item) {
                // Cek agar nama item tidak kosong/null
                if(!empty($item['nama'])) {
                    ItemPermohonan::create([
                        'permohonan_id' => $permohonan->id,
                        'nama_item' => $item['nama'],
                        'jumlah' => $item['jumlah'],
                    ]);
                }
            }

            DB::commit(); // Simpan permanen jika sukses semua

            // MODIFIKASI REDIRECT DISINI:
            // Arahkan ke route 'permohonan.index' dengan pesan sukses
            return redirect()->route('permohonan.index')->with('success', 'Permohonan Anda berhasil dikirim dan menunggu validasi.');

        } catch (\Exception $e) {
            DB::rollback(); // Batalkan semua jika ada error
            
            // Hapus file jika upload sukses tapi insert DB gagal (cleanup)
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Arahkan kembali ke halaman sebelumnya dengan pesan error spesifik
            // Alert Error di view akan menangkap session('error') ini
            return back()
                ->withInput() // Kembalikan inputan user agar tidak mengetik ulang
                ->with('error', 'Gagal memproses data: ' . $e->getMessage());
        }
    }

    // AJAX: Cari Item (Smart Suggestion dari Database Real)
    public function searchItems(Request $request)
    {
        $query = $request->get('q');

        // Query DISTINCT ke tabel tb_item_permohonans
        $items = ItemPermohonan::select('nama_item')
                    ->distinct()
                    ->where('nama_item', 'LIKE', "%{$query}%")
                    ->limit(10) // Limit diperbanyak sedikit
                    ->get();

        return response()->json($items);
    }

    // DELETE: Hapus Permohonan
    public function destroy($id)
    {
        try {
            // Pastikan hanya bisa menghapus milik sendiri
            $permohonan = Permohonan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
            
            // Hapus file fisik
            if ($permohonan->file_pdf) {
                Storage::disk('public')->delete($permohonan->file_pdf);
            }

            $permohonan->delete(); // Item detail otomatis terhapus (cascade)

            return back()->with('success', 'Data permohonan berhasil dihapus.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // DASHBOARD USER (Untuk View Grafik)
    public function dashboard()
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
        $chartQuery = Permohonan::select(
                DB::raw('COUNT(id) as count'), 
                DB::raw('MONTH(tanggal) as month')
            )
            ->where('user_id', $userId)
            ->whereYear('tanggal', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $chartQuery[$i] ?? 0;
        }

        // 3. RECENT ACTIVITY (5 Data Terakhir)
        $recent = Permohonan::where('user_id', $userId)
                    ->latest()
                    ->take(5)
                    ->get();

        // Pastikan nama view sesuai struktur folder Anda (contoh: dashboard.user)
        return view('dashboards.user_analytics', compact('stats', 'chartData', 'recent'));
    }
}