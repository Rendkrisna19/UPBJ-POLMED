@extends('layout.app')

@section('title', 'Data Pekerjaan')
@section('header', 'Manajemen Pekerjaan')

@section('content')

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-800 p-4 mb-6 shadow-sm flex justify-between items-center">
            <div>
                <p class="font-bold">SUKSES</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white border-t-4 border-polmed-dark shadow-xl rounded-sm">
        
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800 uppercase tracking-wide">Daftar Pekerjaan Berjalan</h3>
                <p class="text-gray-500 text-sm mt-1">Daftar permohonan dengan status <span class="font-bold text-yellow-600">"PROSES"</span>.</p>
            </div>
            
            <div class="relative">
                <input type="text" placeholder="Cari Unit / Judul..." class="pl-10 pr-4 py-2 border border-gray-300 focus:border-polmed-dark focus:ring-1 focus:ring-polmed-dark w-64 text-sm transition-all">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-800 text-white text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="p-4 border-r border-gray-600 w-16 text-center">No</th>
                        <th class="p-4 border-r border-gray-600">Unit Pengirim</th>
                        <th class="p-4 border-r border-gray-600">Detail Pekerjaan</th>
                        <th class="p-4 border-r border-gray-600 text-center">Tgl Masuk</th>
                        <th class="p-4 border-r border-gray-600 text-center">Status</th>
                        <th class="p-4 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    @forelse($data as $key => $item)
                    <tr class="hover:bg-purple-50 transition-colors group">
                        <td class="p-4 text-center font-bold text-gray-500">{{ $data->firstItem() + $key }}</td>
                        
                        <td class="p-4">
                            <p class="font-bold text-polmed-dark text-base">{{ $item->user->unit ?? 'Unknown' }}</p>
                            <p class="text-xs text-gray-500">{{ $item->user->name }}</p>
                        </td>

                        <td class="p-4">
                            <p class="font-bold text-gray-800 mb-1">{{ $item->judul }}</p>
                            <div class="bg-gray-50 p-2 border border-gray-200 text-xs text-gray-600 rounded-sm">
                                <ul class="list-disc pl-4 grid grid-cols-2 gap-x-4">
                                    @foreach($item->items as $detail)
                                        <li>{{ $detail->nama_item }} <span class="font-bold">({{ $detail->jumlah }})</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            @if($item->file_pdf)
                                <a href="{{ Storage::url($item->file_pdf) }}" target="_blank" class="text-blue-600 hover:underline text-xs mt-1 inline-flex items-center font-bold">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    Lihat Lampiran PDF
                                </a>
                            @endif
                        </td>

                        <td class="p-4 text-center whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        </td>

                        <td class="p-4 text-center">
                            <span class="px-3 py-1 text-xs font-bold uppercase bg-yellow-100 text-yellow-700 border border-yellow-200 rounded-full shadow-sm">
                                {{ $item->status }}
                            </span>
                        </td>

                        <td class="p-4 text-center">
                            <div class="flex flex-col gap-2">
                                <form action="{{ route('pekerjaan.update', $item->id) }}" method="POST" onsubmit="return confirm('Tandai pekerjaan ini sebagai SELESAI?');">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 text-white px-3 py-1.5 text-xs font-bold uppercase hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Selesai
                                    </button>
                                </form>
                                
                                <button class="w-full border border-gray-300 text-gray-600 px-3 py-1.5 text-xs font-bold uppercase hover:bg-gray-50 transition-all">
                                    Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                <p class="text-lg font-medium">Tidak ada pekerjaan berjalan.</p>
                                <p class="text-sm">Semua permohonan baru harus disetujui terlebih dahulu di menu Permohonan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-gray-50 border-t border-gray-200">
            {{ $data->links() }}
        </div>
    </div>

@endsection