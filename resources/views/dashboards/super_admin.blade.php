@extends('layout.app')

@section('title', 'Dashboard Super Admin')

@section('content')

    <div class="bg-gradient-to-r from-polmed-dark to-purple-600 rounded-2xl p-8 mb-8 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->name }}!</h2>
            <p class="text-purple-100">Selamat datang kembali di Panel Pengadaan Barang.</p>
        </div>
        <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
        <div class="absolute bottom-0 right-20 -mb-10 w-20 h-20 bg-white opacity-10 rounded-full"></div>
    </div>

    <h3 class="font-bold text-gray-700 text-lg mb-4">Daftar Permohonan Terbaru</h3>
    
    <div id="table-container">
        @include('components.table-permohonan', ['data' => $data]) 
    </div>

@endsection