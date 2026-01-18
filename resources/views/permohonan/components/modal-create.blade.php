<div id="modalCreate" class="fixed inset-0 z-50 hidden overflow-y-auto font-sans" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-polmed-dark/80 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
        
        <div class="relative bg-white text-left overflow-visible transform transition-all sm:my-8 sm:max-w-4xl sm:w-full 
                    border-4 border-polmed-maroon rounded-2xl shadow-[12px_12px_0px_0px_rgba(0,0,0,0.4)]">
            
            <div class="bg-polmed-maroon px-6 py-4 flex justify-between items-center border-b-4 border-polmed-maroon">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white rounded-md flex items-center justify-center border-2 border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,0.3)]">
                        <svg class="w-5 h-5 text-polmed-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-xl font-retro text-white tracking-widest shadow-black drop-shadow-md" id="modal-title">
                        FORMULIR PENGAJUAN BARU
                    </h3>
                </div>
                <button type="button" onclick="closeModal()" class="text-white hover:text-yellow-400 transition-colors transform hover:rotate-90 duration-200">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="px-6 py-6 bg-white">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        <div class="relative">
                            <label class="block text-xs font-black text-polmed-maroon uppercase tracking-widest mb-2">Unit Pemohon</label>
                            <div class="relative">
                                <input type="text" value="{{ Auth::user()->unit ?? '-' }}" readonly 
                                    class="w-full bg-gray-100 border-2 border-gray-300 rounded-lg p-3 font-bold text-gray-500 cursor-not-allowed uppercase">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-polmed-maroon uppercase tracking-widest mb-2">Tanggal Pengajuan</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required 
                                class="w-full border-2 border-polmed-maroon rounded-lg p-3 font-bold text-gray-800 focus:outline-none focus:bg-purple-50 focus:shadow-[4px_4px_0px_0px_#7D1C36] transition-all cursor-pointer">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-polmed-maroon uppercase tracking-widest mb-2">Judul Permohonan</label>
                            <input type="text" name="judul" placeholder="Contoh: Pengadaan ATK Bulan Januari..." required 
                                class="w-full border-2 border-polmed-maroon rounded-lg p-3 font-bold text-gray-800 placeholder-gray-400 focus:outline-none focus:bg-purple-50 focus:shadow-[4px_4px_0px_0px_#7D1C36] transition-all">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-polmed-maroon uppercase tracking-widest mb-2">Dokumen Pendukung (PDF)</label>
                            <input type="file" name="file_pdf" accept=".pdf" required 
                                class="w-full text-sm text-gray-500 border-2 border-polmed-maroon rounded-lg cursor-pointer bg-gray-50 focus:outline-none
                                file:mr-4 file:py-3 file:px-4
                                file:rounded-l-md file:border-0
                                file:text-sm file:font-bold file:uppercase
                                file:bg-polmed-maroon file:text-white
                                hover:file:bg-purple-900 transition-all">
                            <p class="mt-1 text-[10px] text-gray-400 font-bold">* Maksimal ukuran file 2MB.</p>
                        </div>
                    </div>

                    <div class="border-4 border-gray-200 rounded-xl p-4 bg-gray-50 relative overflow-visible">
                        <div class="absolute -top-3 left-4 bg-gray-50 px-2">
                            <h4 class="text-sm font-black text-polmed-maroon uppercase tracking-widest">DAFTAR ITEM BARANG</h4>
                        </div>

                        <div class="flex justify-end mb-4">
                            <button type="button" onclick="addRowModal()" 
                                class="flex items-center gap-2 bg-white text-polmed-maroon px-4 py-2 text-xs font-black uppercase tracking-wider border-2 border-polmed-maroon rounded shadow-[3px_3px_0px_0px_#7D1C36] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-none transition-all active:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Item
                            </button>
                        </div>
                        
                        <div class="overflow-visible">
                            <table class="w-full" id="modalItemsTable">
                                <tbody class="space-y-3 block">
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-100 px-6 py-4 sm:flex sm:flex-row-reverse border-t-2 border-gray-200 gap-3">
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border-2 border-polmed-maroon shadow-[4px_4px_0px_0px_#4a0f1f] text-sm font-black text-white bg-polmed-maroon hover:bg-purple-900 hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] focus:outline-none rounded-lg uppercase tracking-widest transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        Kirim Pengajuan
                    </button>
                    <button type="button" onclick="closeModal()" class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border-2 border-gray-400 shadow-[4px_4px_0px_0px_#9CA3AF] text-sm font-black text-gray-600 bg-white hover:bg-gray-50 hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] focus:outline-none rounded-lg uppercase tracking-widest transition-all">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let modalRowCount = 0;

    document.addEventListener('DOMContentLoaded', () => {
        addRowModal(); 
    });

    function addRowModal() {
        const tbody = document.querySelector('#modalItemsTable tbody');
        const tr = document.createElement('tr');
        // z-index menurun (50, 49, 48...) agar dropdown baris atas menimpa baris bawah
        const zIndex = 50 - modalRowCount; 
        
        // Relative positioning penting untuk dropdown absolute
        tr.className = `flex gap-3 mb-3 items-center animate-fade-in-up relative z-[${zIndex}]`; 
        tr.style.zIndex = zIndex; 

        // CSS Input Style
        const inputStyle = "w-full border-2 border-gray-300 rounded-lg p-2.5 text-sm font-bold text-gray-700 focus:border-polmed-maroon focus:outline-none focus:bg-white transition-colors placeholder-gray-400 uppercase";
        
        tr.innerHTML = `
            <div class="w-8 pt-0 text-center font-black text-polmed-maroon text-lg index-num drop-shadow-sm opacity-50"></div>
            
            <div class="flex-1 relative group">
                <input type="text" name="items[${modalRowCount}][nama]" 
                       class="${inputStyle} item-search-modal" 
                       placeholder="Cari Nama Barang..." autocomplete="off">
                
                <ul class="suggestions-modal absolute left-0 top-full w-full bg-white border-2 border-polmed-maroon rounded-b-lg shadow-[6px_6px_0px_0px_rgba(0,0,0,0.2)] hidden max-h-48 overflow-y-auto text-sm mt-1 z-50"></ul>
            </div>
            
            <div class="w-24">
                <input type="number" name="items[${modalRowCount}][jumlah]" value="1" min="1" 
                       class="${inputStyle} text-center" title="Jumlah">
            </div>
            
            <button type="button" onclick="removeRowModal(this)" 
                    class="p-2.5 bg-white text-red-500 border-2 border-red-200 rounded-lg hover:bg-red-500 hover:text-white hover:border-red-600 transition-all shadow-sm group">
                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        `;

        tbody.appendChild(tr);
        modalRowCount++;
        updateIndexModal();
        attachSearchModal(tr.querySelector('.item-search-modal'));
    }

    function removeRowModal(btn) {
        const tbody = document.querySelector('#modalItemsTable tbody');
        if(tbody.children.length > 1) {
            btn.closest('tr').remove();
            updateIndexModal();
        } else {
            alert('Minimal harus ada 1 barang dalam pengajuan!');
        }
    }

    function updateIndexModal() {
        document.querySelectorAll('#modalItemsTable .index-num').forEach((el, idx) => {
            el.textContent = (idx + 1) + ".";
        });
    }

    // LOGIKA PENCARIAN & CEGAH DUPLIKAT
    function attachSearchModal(input) {
        const ul = input.nextElementSibling;
        
        // 1. Event saat mengetik
        input.addEventListener('input', function() {
            const val = this.value;
            if(val.length < 1) { ul.classList.add('hidden'); return; }

            fetch(`{{ route('items.search') }}?q=${val}`)
                .then(res => res.json())
                .then(data => {
                    ul.innerHTML = '';
                    if(data.length > 0) {
                        ul.classList.remove('hidden');
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.nama_item;
                            li.className = "px-4 py-2 hover:bg-polmed-maroon hover:text-white cursor-pointer font-bold border-b border-gray-100 last:border-0 transition-colors flex justify-between items-center";
                            
                            // Tambahkan icon panah kecil biar keren
                            li.innerHTML = `<span>${item.nama_item}</span> <span class="text-xs opacity-50">Select</span>`;

                            li.onclick = () => {
                                // --- CEK DUPLIKASI DISINI ---
                                const allInputs = document.querySelectorAll('.item-search-modal');
                                let isDuplicate = false;
                                
                                allInputs.forEach(otherInput => {
                                    // Cek jika input lain memiliki nilai yang sama dengan yang mau dipilih
                                    if(otherInput !== input && otherInput.value === item.nama_item) {
                                        isDuplicate = true;
                                    }
                                });

                                if(isDuplicate) {
                                    alert('Barang "' + item.nama_item + '" sudah Anda pilih di baris lain!');
                                    // Jangan set value, jangan tutup dropdown (opsional), atau reset input
                                    input.value = ''; 
                                    return;
                                }

                                // Jika lolos cek duplikat
                                input.value = item.nama_item;
                                ul.classList.add('hidden');
                            };
                            ul.appendChild(li);
                        });
                    } else {
                        ul.classList.add('hidden');
                    }
                });
        });

        // 2. Tutup dropdown jika klik di luar
        document.addEventListener('click', function(e) {
            if(!input.contains(e.target) && !ul.contains(e.target)) {
                ul.classList.add('hidden');
            }
        });
    }
</script>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.3s ease-out forwards;
    }
</style>