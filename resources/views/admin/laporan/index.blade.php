@section('title', 'Statistik & Laporan')

<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        {{-- Header Section Tetap Sama --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight">Statistik & Laporan</h1>
                <p class="text-sm text-slate-500 mt-1">Visualisasi data verifikasi media massa.</p>
            </div>
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                <span class="text-xs font-bold text-slate-600">Data Terupdate: {{ date('d/m/Y') }}</span>
            </div>
        </div>

        {{-- Statistik Cards Tetap Sama --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            {{-- ... (Gunakan kode card yang sudah ada sebelumnya) ... --}}
        </div>

        {{-- SECTION GRAFIK (Pengganti Tabel) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            {{-- Grafik Lingkaran (Donut Chart) --}}
            <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-slate-50 flex flex-col items-center">
                <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest mb-8 text-center">Persentase Verifikasi</h3>
                <div class="w-full max-w-[300px]">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            {{-- Grafik Batang (Bar Chart) --}}
            <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-slate-50">
                <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest mb-8">Perbandingan Data</h3>
                <div class="h-[300px]">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    {{-- Script Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data dari Controller
        const dataStats = {
            lengkap: {{ $mediaLengkap }},
            belum: {{ $mediaBelumLengkap }},
            total: {{ $totalMedia }}
        };

        // 1. Donut Chart
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Tervalidasi', 'Belum Lengkap'],
                datasets: [{
                    data: [dataStats.lengkap, dataStats.belum],
                    backgroundColor: ['#10b981', '#f43f5e'],
                    hoverOffset: 10,
                    borderWidth: 0
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { weight: 'bold' } } }
                },
                cutout: '70%'
            }
        });

        // 2. Bar Chart
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Total Media', 'Tervalidasi', 'Belum Lengkap'],
                datasets: [{
                    label: 'Jumlah Media',
                    data: [dataStats.total, dataStats.lengkap, dataStats.belum],
                    backgroundColor: ['#2563eb', '#10b981', '#f43f5e'],
                    borderRadius: 12,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</x-app-layout>