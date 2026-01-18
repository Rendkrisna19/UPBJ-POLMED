@extends('layout.app')

@section('title', 'Validasi Permohonan')
@section('header', 'Validasi Permohonan Masuk')

@section('content')

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm">
            <p class="font-bold">BERHASIL</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm">
            <p class="font-bold">DITOLAK</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white border-t-4 border-blue-600 shadow-xl rounded-sm">
        
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 uppercase tracking-wide">Daftar Permohonan Baru</h3>
            <p class="text-gray-500 text-sm mt-1">Silakan validasi permintaan barang dari unit di bawah ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-800 text-white text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="p-4 w-12 text-center">No</th>
                        <th class="p-4">Tanggal & Unit</th>
                        <th class="p-4">Perihal / Judul</th>
                        <th class="p-4 w-1/3">Rincian Item</th>
                        <th class="p-4 text-center">Lampiran</th>
                        <th class="p-4 text-center w-40">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    @forelse($data as $key => $item)
                    <tr class="hover:bg-blue-50 transition-colors group">
                        <td class="p-4 text-center font-bold text-gray-500">{{ $data->firstItem() + $key }}</td>
                        
                        <td class="p-4">
                            <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 bg-purple-100 text-purple-700 text-xs font-bold rounded">
                                {{ $item->user->unit ?? 'Unit Unknown' }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">{{ $item->user->name }}</p>
                        </td>

                        <td class="p-4 font-semibold text-gray-700">
                            {{ $item->judul }}
                        </td>

                        <td class="p-4">
                            <ul class="list-disc pl-4 text-xs text-gray-600 space-y-1">
                                @foreach($item->items as $detail)
                                    <li>{{ $detail->nama_item }} <b>({{ $detail->jumlah }})</b></li>
                                @endforeach
                            </ul>
                        </td>

                        <td class="p-4 text-center">
                            @if($item->file_pdf)
                                <a href="{{ Storage::url($item->file_pdf) }}" target="_blank" class="text-blue-600 hover:text-blue-800 underline text-xs font-bold">
                                    [PDF]
                                </a>
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>

                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.permohonan.approve', $item->id) }}" method="POST" onsubmit="return confirm('Setujui permohonan ini? Data akan masuk ke tahap PEKERJAAN.');">
                                    @csrf
                                    <button type="submit" title="Setujui" class="w-8 h-8 rounded bg-green-100 text-green-600 hover:bg-green-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.permohonan.reject', $item->id) }}" method="POST" onsubmit="return confirm('Tolak permohonan ini?');">
                                    @csrf
                                    <button type="submit" title="Tolak" class="w-8 h-8 rounded bg-red-100 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p>Tidak ada permohonan baru yang perlu divalidasi.</p>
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