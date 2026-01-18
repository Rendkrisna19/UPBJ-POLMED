<div id="modalProfile" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeProfileModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden transform transition-all">
            
            <div class="bg-polmed-dark px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white uppercase tracking-wider flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Pengaturan Akun
                </h3>
                <button onclick="closeProfileModal()" class="text-purple-200 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6">
                <div class="flex border-b border-gray-200 mb-6">
                    <button onclick="switchTab('profile')" id="tab-profile" class="px-4 py-2 text-sm font-bold text-polmed-dark border-b-2 border-polmed-dark focus:outline-none">
                        Profil Saya
                    </button>
                    <button onclick="switchTab('password')" id="tab-password" class="px-4 py-2 text-sm font-bold text-gray-500 hover:text-polmed-dark focus:outline-none">
                        Ganti Password
                    </button>
                </div>

                <div id="form-profile">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-start space-x-6">
                            <div class="w-1/3 text-center">
                                <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-4 border-gray-100 shadow-lg mb-3">
                                    @if(Auth::user()->avatar)
                                        <img id="preview-avatar" src="{{ Storage::url(Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div id="preview-placeholder" class="w-full h-full bg-purple-100 flex items-center justify-center text-polmed-dark font-bold text-2xl">
                                            {{ substr(Auth::user()->name, 0, 2) }}
                                        </div>
                                        <img id="preview-avatar" class="hidden w-full h-full object-cover">
                                    @endif
                                </div>
                                <label class="cursor-pointer bg-white border border-gray-300 rounded-md py-1 px-3 text-xs font-bold text-gray-700 hover:bg-gray-50">
                                    Ganti Foto
                                    <input type="file" name="avatar" class="hidden" onchange="previewImage(this)">
                                </label>
                                <p class="text-xs text-gray-400 mt-2">Max 2MB (JPG/PNG)</p>
                            </div>

                            <div class="w-2/3 space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full border border-gray-300 rounded p-2 text-sm focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full border border-gray-300 rounded p-2 text-sm focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Unit Kerja / Bagian</label>
                                    <input type="text" name="unit" value="{{ Auth::user()->unit }}" class="w-full border border-gray-300 rounded p-2 text-sm bg-gray-50 text-gray-500" {{ Auth::user()->role != 'super_admin' ? 'readonly' : '' }}>
                                    @if(Auth::user()->role != 'super_admin')
                                        <p class="text-xs text-red-400 mt-1 italic">*Hubungi Admin untuk ubah Unit</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-polmed-dark text-white px-6 py-2 rounded font-bold text-sm hover:bg-purple-900 shadow-md">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <div id="form-password" class="hidden">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password Saat Ini</label>
                                <input type="password" name="current_password" class="w-full border border-gray-300 rounded p-2 focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password Baru</label>
                                    <input type="password" name="password" class="w-full border border-gray-300 rounded p-2 focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark" required placeholder="Min 8 Karakter & Angka">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ulangi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded p-2 focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark" required>
                                </div>
                            </div>
                            <div class="bg-yellow-50 p-3 rounded text-xs text-yellow-700 border border-yellow-200">
                                <strong>Syarat Keamanan:</strong> Password minimal 8 karakter dan harus mengandung kombinasi huruf dan angka.
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded font-bold text-sm hover:bg-red-700 shadow-md">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function openProfileModal() {
        document.getElementById('modalProfile').classList.remove('hidden');
    }

    function closeProfileModal() {
        document.getElementById('modalProfile').classList.add('hidden');
    }

    function switchTab(tabName) {
        const formProfile = document.getElementById('form-profile');
        const formPass = document.getElementById('form-password');
        const tabProfile = document.getElementById('tab-profile');
        const tabPass = document.getElementById('tab-password');

        if(tabName === 'profile') {
            formProfile.classList.remove('hidden');
            formPass.classList.add('hidden');
            tabProfile.classList.add('border-b-2', 'border-polmed-dark', 'text-polmed-dark');
            tabProfile.classList.remove('text-gray-500');
            tabPass.classList.remove('border-b-2', 'border-polmed-dark', 'text-polmed-dark');
            tabPass.classList.add('text-gray-500');
        } else {
            formProfile.classList.add('hidden');
            formPass.classList.remove('hidden');
            tabPass.classList.add('border-b-2', 'border-polmed-dark', 'text-polmed-dark');
            tabPass.classList.remove('text-gray-500');
            tabProfile.classList.remove('border-b-2', 'border-polmed-dark', 'text-polmed-dark');
            tabProfile.classList.add('text-gray-500');
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview-avatar');
                const ph = document.getElementById('preview-placeholder');
                
                if(ph) ph.classList.add('hidden');
                img.classList.remove('hidden');
                img.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>