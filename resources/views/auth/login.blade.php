<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem UPBJ POLMED</title>
    <link href="https://fonts.googleapis.com/css2?family=Passion+One:wght@700;900&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
                            maroon: '#7D1C36', 
                            dark: '#4A148C',
                            accent: '#FFD700'
                        } 
                    },
                    boxShadow: {
                        'retro': '6px 6px 0px 0px #7D1C36',
                        'button': '4px 4px 0px 0px rgba(0,0,0,0.3)',
                    }
                }
            }
        }
    </script>
    
    <style>
        .retro-text-style {
            color: white;
            -webkit-text-stroke: 1.5px #7D1C36; /* Stroke sedikit ditipiskan agar pas dgn ukuran kecil */
            text-shadow: 4px 4px 0px #7D1C36;
            letter-spacing: 0.05em;
        }
        
        .btn-retro {
            color: white;
            background-color: #7D1C36;
            border: 3px solid white;
            box-shadow: 4px 4px 0px #4a0f1f;
            transition: all 0.2s ease;
        }
        .btn-retro:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px #4a0f1f;
        }
        .btn-retro:active {
             transform: translate(2px, 2px);
             box-shadow: 0px 0px 0px #4a0f1f;
        }
    </style>
</head>

<body class="bg-[url('/assets/images/bg-upbj.png')] bg-cover bg-center bg-no-repeat h-screen flex items-center justify-center overflow-hidden font-sans relative">

    <div class="absolute inset-0 bg-polmed-maroon/70 mix-blend-multiply z-0"></div>
    
    <div class="w-full max-w-md p-4 relative z-10">
        
        <div class="flex justify-center mb-4">
             <img src="{{ asset('assets/images/logo.png') }}" alt="Logo POLMED" class="h-24 md:h-28 drop-shadow-[0_0_10px_rgba(255,255,255,0.7)]">
        </div>

        <div class="text-center mb-6">
            <h1 class="font-retro text-5xl md:text-6xl font-black retro-text-style mb-1">
                SISTEM UPBJ
            </h1>
             <h2 class="font-retro text-2xl md:text-3xl font-bold text-white tracking-wider" style="text-shadow: 2px 2px 0px #7D1C36;">
                POLITEKNIK NEGERI MEDAN
            </h2>
        </div>
        
        <div class="bg-white/95 border-4 border-polmed-maroon rounded-2xl shadow-retro overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-polmed-maroon text-sm font-bold mb-1 uppercase tracking-wider">Email Kampus</label>
                        <input type="email" name="email" class="w-full px-4 py-3 text-base border-2 border-polmed-maroon rounded-lg focus:outline-none focus:ring-2 focus:ring-polmed-maroon/50 font-semibold text-gray-800 bg-gray-50" placeholder="nama@polmed.ac.id" required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-polmed-maroon text-sm font-bold mb-1 uppercase tracking-wider">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 text-base border-2 border-polmed-maroon rounded-lg focus:outline-none focus:ring-2 focus:ring-polmed-maroon/50 font-semibold text-gray-800 bg-gray-50" placeholder="••••••••" required>
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-2 rounded mb-4 text-xs font-bold">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <button type="submit" class="w-full py-3 rounded-lg font-retro text-2xl tracking-widest btn-retro">
                        MASUK SEKARANG
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-6 text-center text-white font-bold text-xs tracking-widest opacity-80" style="text-shadow: 1px 1px 0 #7D1C36">
            &copy; 2026 UPT KOMPUTER POLMED. INNOVATIVE WEBSITE.
        </div>
    </div>

</body>
</html>