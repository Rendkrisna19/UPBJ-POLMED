<div class="flex flex-col h-full w-full bg-[#7D1C36] text-white relative overflow-hidden">
    
    <div class="absolute inset-0 bg-[url('/assets/images/noise.png')] opacity-10 pointer-events-none"></div>

    <div class="h-24 flex items-center px-6 border-b-4 border-[#5a1427] bg-[#7D1C36] z-10">
        <img src="https://i0.wp.com/tambahpinter.com/wp-content/uploads/2020/04/Logo-POLMED-2048x1932.png" 
             alt="Logo Polmed" 
             class="w-12 h-12 mr-3 object-contain bg-white rounded-lg p-1 shadow-[2px_2px_0px_rgba(0,0,0,0.3)] border-2 border-white">
        <div>
            <h1 class="font-retro font-black text-3xl tracking-wide leading-none text-white ">POLMED</h1>
            <span class="text-white/80 text-[10px] font-bold tracking-widest uppercase block mt-1">Sistem Pengadaan</span>
        </div>
    </div>

    <div class="px-6 py-6 flex items-center border-b border-white/10 bg-[#69172d]">
        <div class="w-10 h-10 rounded-md overflow-hidden border-2 border-white/50 mr-3 shadow-sm">
            @if(Auth::user()->avatar)
                <img src="{{ Storage::url(Auth::user()->avatar) }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-white text-[#7D1C36] flex items-center justify-center text-sm font-black font-retro">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
            @endif
        </div>
        <div class="overflow-hidden">
            <p class="text-sm font-bold truncate w-32 tracking-tight">{{ Auth::user()->name }}</p>
            <div class="flex items-center">
                <div class="w-2 h-2 bg-green-400 rounded-full mr-1.5 animate-pulse"></div>
                <p class="text-[10px] text-white/70 uppercase font-semibold tracking-wider">{{ Auth::user()->unit ?? Auth::user()->role }}</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        
        @php
            $user = Auth::user();
            $role = $user->role;
            $dashRoute = match($role) {
                'super_admin' => 'dashboard.super',
                'admin' => 'dashboard.admin',
                default => 'dashboard.user'
            };
        @endphp

        <a href="{{ route($dashRoute) }}" 
           class="flex items-center px-4 py-3 text-sm transition-all duration-200 rounded-r-lg group border-l-4
           {{ request()->routeIs('dashboard.*') 
              ? 'bg-white/10 text-white font-bold border-white shadow-inner translate-x-1' 
              : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white hover:border-white/50' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.*') ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span class="tracking-wide">DASHBOARD</span>
        </a>

        @if($role == 'user')
            <p class="px-4 mt-8 mb-2 text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">Main Menu</p>
            
            <a href="{{ route('permohonan.index') }}" 
            class="flex items-center px-4 py-3 text-sm transition-all duration-200 rounded-r-lg group border-l-4
            {{ request()->routeIs('permohonan.*') 
               ? 'bg-white/10 text-white font-bold border-white shadow-inner translate-x-1' 
               : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white hover:border-white/50' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="tracking-wide">PERMOHONAN SAYA</span>
            </a>
        @endif

        @if(in_array($role, ['admin', 'super_admin']))
            
            <p class="px-4 mt-8 mb-2 text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">Admin Area</p>

            <a href="{{ route('admin.permohonan.index') }}" 
            class="flex items-center px-4 py-3 text-sm transition-all duration-200 rounded-r-lg group border-l-4
            {{ request()->routeIs('admin.permohonan.*') 
               ? 'bg-white/10 text-white font-bold border-white shadow-inner translate-x-1' 
               : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white hover:border-white/50' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span class="tracking-wide">VALIDASI MASUK</span>
                
                @php $countBaru = \App\Models\Permohonan::where('status', 'Baru')->count(); @endphp
                @if($countBaru > 0)
                    <span class="ml-auto bg-white text-[#7D1C36] text-[10px] font-black px-2 py-0.5 rounded-sm shadow-sm">{{ $countBaru }}</span>
                @endif
            </a>

            <a href="{{ route('pekerjaan.index') }}" class="flex items-center px-4 py-3 text-sm transition-all duration-200 rounded-r-lg group border-l-4
            {{ request()->routeIs('pekerjaan.*') ? 'bg-white/10 text-white font-bold border-white translate-x-1' : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="tracking-wide">PEKERJAAN (PROSES)</span>
            </a>

            <a href="{{ route('realisasi.index') }}" class="flex items-center px-4 py-3 text-sm transition-all duration-200 rounded-r-lg group border-l-4
            {{ request()->routeIs('realisasi.*') ? 'bg-white/10 text-white font-bold border-white translate-x-1' : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span class="tracking-wide">REALISASI (SELESAI)</span>
            </a>
        @endif

        <p class="px-4 mt-8 mb-2 text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">Akun</p>
        
        <button onclick="openProfileModal()" class="w-full flex items-center px-4 py-3 text-sm text-white/70 hover:bg-white/5 hover:text-white rounded-r-lg border-l-4 border-transparent hover:border-white/50 transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="tracking-wide">PENGATURAN</span>
        </button>

    </nav>

    <div class="p-6 border-t-4 border-[#5a1427] bg-[#69172d]">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex items-center justify-center w-full px-4 py-3 text-sm font-retro text-lg tracking-widest text-[#7D1C36] bg-white border-2 border-white rounded-lg shadow-[3px_3px_0px_0px_rgba(0,0,0,0.3)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 active:translate-y-0 active:shadow-none transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                LOGOUT
            </button>
        </form>
    </div>
</div>