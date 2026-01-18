@extends('layout.app')

@section('title', 'Dashboard Admin')
@section('header', 'Panel Admin Pengadaan')

@section('content')
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-600 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Masuk</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_masuk'] }}</h3>
                </div>
                <div class="p-3 bg-purple-50 rounded-full text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Perlu Diproses</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['perlu_diproses'] }}</h3>
                </div>
                <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-500 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Sedang Dikerjakan</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['sedang_dikerjakan'] }}</h3>
                </div>
                <div class="p-3 bg-yellow-50 rounded-full text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Selesai</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['selesai'] }}</h3>
                </div>
                <div class="p-3 bg-green-50 rounded-full text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-700 mb-4">Tren Permohonan Tahun Ini</h4>
                <div id="adminChart"></div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-bold text-gray-700">Permohonan Masuk Terbaru</h4>
                    <a href="{{ route('permohonan.index') }}" class="text-xs text-purple-600 font-bold hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                    @forelse($terbaru as $item)
                        <div class="flex items-start border-b border-gray-50 pb-3 last:border-0">
                            <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-xs mr-3">
                                {{ substr($item->user->unit ?? 'U', 0, 2) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-gray-800 line-clamp-1">{{ $item->judul }}</p>
                                <p class="text-xs text-gray-500">{{ $item->user->unit }} • {{ $item->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded font-bold 
                                {{ $item->status == 'Baru' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600' }}">
                                {{ $item->status }}
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-sm py-4">Belum ada data masuk.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        var options = {
            series: [{
                name: 'Jumlah Permohonan',
                data: @json($chartData) // Data dari Controller
            }],
            chart: {
                height: 300,
                type: 'bar',
                fontFamily: 'Poppins, sans-serif',
                toolbar: { show: false }
            },
            plotOptions: {
                bar: { borderRadius: 4, columnWidth: '50%' }
            },
            colors: ['#4A148C'],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            grid: { borderColor: '#f3f3f3' }
        };

        var chart = new ApexCharts(document.querySelector("#adminChart"), options);
        chart.render();
    </script>

@endsection