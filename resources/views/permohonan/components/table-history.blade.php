<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-800 text-white text-xs uppercase font-bold tracking-wider">
            <tr>
                <th class="p-4 border-r border-gray-600">No</th>
                <th class="p-4 border-r border-gray-600">Tanggal</th>
                <th class="p-4 border-r border-gray-600">Judul Permohonan</th>
                <th class="p-4 border-r border-gray-600 w-1/3">Detail Item</th>
                <th class="p-4 border-r border-gray-600 text-center">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
            @forelse($data as $key => $item)
            <tr class="hover:bg-purple-50 transition-colors group">
                <td class="p-4 text-center font-bold">{{ $data->firstItem() + $key }}</td>
                <td class="p-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                <td class="p-4 font-semibold text-polmed-dark">{{ $item->judul }}</td>
                <td class="p-4">
                    <ul class="list-disc pl-4 text-xs text-gray-600 space-y-1">
                        @foreach($item->items as $detail)
                            <li><span class="font-bold">{{ $detail->nama_item }}</span> ({{ $detail->jumlah }})</li>
                        @endforeach
                    </ul>
                </td>
                <td class="p-4 text-center">
                    @php
                        $statusClass = match($item->status) {
                            'Baru' => 'bg-blue-100 text-blue-700 border border-blue-200',
                            'Proses' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                            'Selesai' => 'bg-green-100 text-green-700 border border-green-200',
                            'Ditolak' => 'bg-red-100 text-red-700 border border-red-200',
                            default => 'bg-gray-100'
                        };
                    @endphp
                    <span class="px-3 py-1 text-xs font-bold uppercase {{ $statusClass }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="p-4 text-center">
                    @if($item->status == 'Baru')
                        <form action="{{ route('permohonan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-white hover:bg-red-600 px-3 py-1 transition-all text-xs font-bold uppercase border border-red-200 hover:border-red-600">
                                Batal
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-xs italic">Locked</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-400 italic bg-gray-50">
                    Belum ada data permohonan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="p-4 bg-gray-50 border-t border-gray-200">
    {{ $data->links() }} 
</div>