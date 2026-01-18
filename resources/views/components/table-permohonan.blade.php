<div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider">
                <th class="px-6 py-4 border-b">No</th>
                <th class="px-6 py-4 border-b">Unit</th>
                <th class="px-6 py-4 border-b">Judul Permohonan</th>
                <th class="px-6 py-4 border-b">Tanggal</th>
                <th class="px-6 py-4 border-b">Status</th>
                <th class="px-6 py-4 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
            @forelse($data as $key => $item)
            <tr class="hover:bg-purple-50 transition-colors">
                <td class="px-6 py-4 font-medium">{{ $key + 1 }}</td>
                <td class="px-6 py-4 font-semibold text-gray-800">{{ $item['unit'] }}</td>
                <td class="px-6 py-4">{{ $item['judul'] }}</td>
                <td class="px-6 py-4">{{ $item['tanggal'] }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-bold rounded-full 
                        {{ $item['status'] == 'Baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $item['status'] }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <button class="text-polmed-dark hover:text-purple-700 font-medium text-xs underline">Detail</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                    Tidak ada data ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>