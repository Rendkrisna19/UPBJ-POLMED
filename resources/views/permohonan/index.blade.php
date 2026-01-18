@extends('layout.app')

@section('title', 'Permohonan Saya')
@section('header', 'PANEL PERMOHONAN')

@section('content')

    @if(session('success'))
        <div class="bg-white border-2 border-green-600 p-4 mb-6 shadow-[4px_4px_0px_0px_#16A34A] flex items-start gap-3 rounded-lg animate-fade-in-down">
            <div class="text-green-600 mt-0.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <h4 class="font-black text-green-700 uppercase tracking-wider text-sm">Berhasil</h4>
                <p class="text-green-800 font-medium text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-white border-2 border-red-600 p-4 mb-6 shadow-[4px_4px_0px_0px_#DC2626] flex items-start gap-3 rounded-lg animate-fade-in-down">
            <div class="text-red-600 mt-0.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <div>
                <h4 class="font-black text-red-700 uppercase tracking-wider text-sm">Gagal</h4>
                <p class="text-red-800 font-medium text-sm">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
        <div>
            <h2 class="text-4xl font-retro text-polmed-maroon  tracking-wide">DAFTAR PERMOHONAN</h2>
            <div class="flex items-center gap-2 mt-1">
                <div class="h-1 w-8 bg-polmed-maroon"></div>
                <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Kelola pengajuan barang unit Anda</p>
            </div>
        </div>
        
        <button onclick="openModal()" 
                class="group relative px-6 py-3 font-retro text-xl tracking-widest bg-polmed-maroon text-white border-2 border-polmed-maroon rounded-lg shadow-[4px_4px_0px_0px_#4a0f1f] hover:bg-white hover:text-polmed-maroon hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] transition-all duration-200 ease-out">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                BUAT BARU
            </span>
        </button>
    </div>

    <div class="bg-white border-4 border-polmed-maroon rounded-2xl shadow-[8px_8px_0px_0px_rgba(125,28,54,0.15)] overflow-hidden relative">
        
        <div class="absolute top-0 left-0 w-full h-1 bg-gray-100 border-b border-gray-200"></div>

        <div class="p-6">
            @include('permohonan.components.table-history', ['data' => $riwayat])
        </div>
    </div>

    @include('permohonan.components.modal-create')

    <script>
        function openModal() {
            const modal = document.getElementById('modalCreate');
            if(modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; 
            }
        }

        function closeModal() {
            const modal = document.getElementById('modalCreate');
            if(modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto'; 
            }
        }
    </script>

    <style>
        /* Animasi masuk halus untuk alert */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -10px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-fade-in-down {
            animation: fadeInDown 0.3s ease-out forwards;
        }
        
        /* Helper class untuk efek stroke teks judul */
        .retro-text-stroke {
            /* Fallback shadow jika text-stroke tidak support */
            text-shadow: 2px 2px 0px rgba(125, 28, 54, 0.1); 
        }
    </style>
@endsection