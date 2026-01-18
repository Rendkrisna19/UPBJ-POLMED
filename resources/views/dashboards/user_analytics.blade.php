@extends('layout.app')

@section('title', 'Dashboard User')
@section('header', 'OVERVIEW DASHBOARD')

@section('content')

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="space-y-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="bg-white border-2 border-polmed-maroon rounded-xl p-6 relative group transition-all duration-200 hover:translate-x-1 hover:translate-y-1 shadow-[6px_6px_0px_0px_#7D1C36] hover:shadow-none">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Pengajuan</p>
                        <h3 class="text-4xl font-retro text-polmed-maroon stroke-text">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-polmed-bg border-2 border-polmed-maroon rounded-lg text-polmed-maroon group-hover:bg-polmed-maroon group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border-2 border-blue-600 rounded-xl p-6 relative group transition-all duration-200 hover:translate-x-1 hover:translate-y-1 shadow-[6px_6px_0px_0px_#2563EB] hover:shadow-none">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Menunggu</p>
                        <h3 class="text-4xl font-retro text-blue-600">{{ $stats['baru'] }}</h3>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-blue-50 border-2 border-blue-600 rounded-lg text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border-2 border-yellow-500 rounded-xl p-6 relative group transition-all duration-200 hover:translate-x-1 hover:translate-y-1 shadow-[6px_6px_0px_0px_#EAB308] hover:shadow-none">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Diproses</p>
                        <h3 class="text-4xl font-retro text-yellow-500">{{ $stats['proses'] }}</h3>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-yellow-50 border-2 border-yellow-500 rounded-lg text-yellow-500 group-hover:bg-yellow-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border-2 border-green-600 rounded-xl p-6 relative group transition-all duration-200 hover:translate-x-1 hover:translate-y-1 shadow-[6px_6px_0px_0px_#16A34A] hover:shadow-none">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Selesai</p>
                        <h3 class="text-4xl font-retro text-green-600">{{ $stats['selesai'] }}</h3>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-green-50 border-2 border-green-600 rounded-lg text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 bg-white border-4 border-polmed-maroon rounded-2xl p-6 shadow-[8px_8px_0px_0px_rgba(125,28,54,0.15)]">
                <div class="flex justify-between items-center mb-6 border-b-2 border-dashed border-gray-200 pb-4">
                    <h4 class="text-xl font-retro tracking-wide text-polmed-maroon">STATISTIK TAHUN {{ date('Y') }}</h4>
                    <span class="text-[10px] font-bold text-white bg-polmed-maroon px-3 py-1 rounded-full uppercase tracking-widest animate-pulse">Live Data</span>
                </div>
                <div id="chartPermohonan" class="w-full h-80"></div>
            </div>

            <div class="bg-white border-4 border-polmed-maroon rounded-2xl p-6 shadow-[8px_8px_0px_0px_rgba(125,28,54,0.15)] flex flex-col h-full">
                <div class="flex justify-between items-center mb-6 border-b-2 border-dashed border-gray-200 pb-4">
                    <h4 class="text-xl font-retro tracking-wide text-polmed-maroon">AKTIVITAS TERKINI</h4>
                    <a href="{{ route('permohonan.index') }}" class="text-xs font-bold text-gray-400 hover:text-polmed-maroon hover:underline decoration-2 underline-offset-2 transition-colors">LIHAT SEMUA</a>
                </div>
                
                <div class="flex-1 overflow-y-auto pr-2 space-y-3">
                    @forelse($recent as $item)
                        <div class="group flex items-center justify-between p-3 border-2 border-transparent hover:border-gray-100 hover:bg-gray-50 rounded-xl transition-all duration-200 cursor-default">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg border-2 flex items-center justify-center font-black text-sm shadow-sm
                                    {{ $item->status == 'Baru' ? 'border-blue-200 bg-blue-50 text-blue-600' : 
                                      ($item->status == 'Proses' ? 'border-yellow-200 bg-yellow-50 text-yellow-600' : 
                                      ($item->status == 'Selesai' ? 'border-green-200 bg-green-50 text-green-600' : 'border-red-200 bg-red-50 text-red-600')) }}">
                                    {{ substr($item->status, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800 truncate w-32 md:w-36 group-hover:text-polmed-maroon transition-colors">{{ $item->judul }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">{{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}</p>
                                </div>
                            </div>
                            
                            <span class="text-[10px] font-black px-2 py-1 rounded border
                                {{ $item->status == 'Baru' ? 'text-blue-700 bg-blue-50 border-blue-200' : 
                                  ($item->status == 'Proses' ? 'text-yellow-700 bg-yellow-50 border-yellow-200' : 
                                  ($item->status == 'Selesai' ? 'text-green-700 bg-green-50 border-green-200' : 'text-red-700 bg-red-50 border-red-200')) }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center h-40 text-gray-300">
                            <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <span class="text-sm font-bold">Belum ada aktivitas</span>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-6 pt-4 border-t-2 border-dashed border-gray-200">
                    <a href="{{ route('permohonan.index') }}" 
                       class="block w-full text-center py-4 rounded-xl font-retro text-xl tracking-widest border-2 border-polmed-maroon
                              bg-polmed-maroon text-white shadow-[4px_4px_0px_0px_#4a0f1f]
                              hover:bg-white hover:text-polmed-maroon hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none
                              transition-all duration-300 ease-out">
                        + BUAT PERMOHONAN BARU
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            var dataBulan = @json($chartData);

            var options = {
                series: [{
                    name: "Jumlah Pengajuan",
                    data: dataBulan
                }],
                chart: {
                    height: 320,
                    type: 'area', 
                    fontFamily: 'Poppins, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                // Mengubah warna chart menjadi Maroon Polmed
                colors: ['#7D1C36'], 
                dataLabels: { enabled: false },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.6,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                },
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#9CA3AF',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    tickAmount: 4,
                    labels: {
                        formatter: function(val) { return val.toFixed(0) },
                        style: {
                            colors: '#9CA3AF',
                            fontWeight: 600
                        }
                    }
                },
                grid: {
                    borderColor: '#F3F4F6',
                    strokeDashArray: 4,
                    padding: { top: 0, right: 0, bottom: 0, left: 10 }
                },
                tooltip: {
                    theme: 'light',
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins, sans-serif',
                    },
                    y: {
                        formatter: function (val) {
                            return val + " Data"
                        }
                    },
                    marker: {
                        show: true,
                    },
                }
            };

            var chart = new ApexCharts(document.querySelector("#chartPermohonan"), options);
            chart.render();
        });
    </script>
@endsection