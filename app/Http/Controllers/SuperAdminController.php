<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permohonan; // Gunakan Model asli, jangan dummy array lagi

class SuperAdminController extends Controller
{
    public function index(Request $request)
    {
        // Ambil Data Real dari Database
        $query = Permohonan::with('user');

        // Logic Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('unit', 'like', "%{$search}%");
                  });
        }

        $data = $query->latest()->paginate(10);

        // Jika AJAX (Search)
        if ($request->ajax()) {
            return view('components.table-permohonan', compact('data'))->render();
        }

        return view('dashboards.super_admin', compact('data'));
    }
}