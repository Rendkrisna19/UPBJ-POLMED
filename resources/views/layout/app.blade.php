<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - UPBJ POLMED</title>
    <link href="https://fonts.googleapis.com/css2?family=Passion+One:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        'sans': ['Poppins', 'sans-serif'],
                        'retro': ['Passion One', 'cursive'] 
                    },
                    colors: {
                        polmed: {
                            maroon: '#7D1C36',   /* Warna Utama Baru */
                            light: '#A02345',    /* Maroon Terang */
                            bg: '#F8F1F3',       /* Background halaman agak kemerahan dikit */
                            accent: '#FFD700'    /* Kuning emas untuk notifikasi */
                        }
                    },
                    boxShadow: {
                        'retro': '4px 4px 0px 0px #7D1C36',
                        'retro-sm': '2px 2px 0px 0px #7D1C36',
                    }
                }
            }
        }
    </script>
    <style>
        /* Scrollbar Retro */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #7D1C36; border: 2px solid #f1f1f1; }
        ::-webkit-scrollbar-thumb:hover { background: #5a1427; }

        /* Text Stroke Effect */
        .retro-text-stroke {
            -webkit-text-stroke: 1px #7D1C36;
            text-shadow: 2px 2px 0px rgba(125, 28, 54, 0.2);
        }
    </style>
</head>
<body class="bg-polmed-bg font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 flex-shrink-0 z-20 shadow-retro border-r-4 border-polmed-maroon">
            <x-sidebar />
        </aside>

        <div class="flex-1 flex flex-col w-full overflow-hidden relative">
            
            <header class="h-20 bg-white flex items-center justify-between px-8 sticky top-0 z-10 border-b-4 border-polmed-maroon">
                
                <div>
                    <h2 class="text-3xl font-retro font-bold text-polmed-maroon tracking-wide">@yield('header')</h2>
                    <p class="text-xs font-bold text-gray-400 tracking-widest uppercase mt-0.5">Sistem Informasi Pengadaan Barang</p>
                </div>
                
                <div class="flex items-center gap-6">
                    
                    <button class="relative text-gray-400 hover:text-polmed-maroon transition-colors transform hover:scale-110 duration-200">
                        <span class="absolute top-0 right-0 h-3 w-3 bg-red-500 rounded-none transform rotate-45 border border-white"></span>
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                    
                    <div class="h-10 w-1 bg-gray-200 transform -skew-x-12"></div>

                    <div class="flex items-center gap-3 cursor-pointer group" onclick="openProfileModal()">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-polmed-maroon leading-tight group-hover:underline decoration-2 underline-offset-2">{{ Auth::user()->name }}</p>
                            <span class="text-[10px] font-black text-white bg-polmed-maroon px-2 py-0.5 rounded-sm inline-block uppercase tracking-wider shadow-retro-sm">
                                {{ Auth::user()->unit ?? str_replace('_', ' ', Auth::user()->role) }}
                            </span>
                        </div>
                        
                        <div class="relative">
                            <div class="w-11 h-11 rounded-lg overflow-hidden border-2 border-polmed-maroon shadow-retro-sm group-hover:translate-x-0.5 group-hover:translate-y-0.5 group-hover:shadow-none transition-all">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Profile" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-polmed-maroon flex items-center justify-center text-white font-retro text-xl pt-1">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </header>
            
            <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-polmed-bg relative">
                @yield('content')
            </main>

        </div>
    </div>

    <x-modal-profile /> 

</body>
</html>