<x-filament-panels::page>
@verbatim
<style>
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .chart-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-top: 24px;
    }
</style>
@endverbatim

    {{-- STAT CARDS --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">

        {{-- Pendapatan Bulan Ini --}}
        <div class="stat-card">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                <span style="font-size:20px;">💰</span>
                <span style="font-size:13px; font-weight:600; color:#16a34a;">Pendapatan Bulan {{ $bulanIni }}</span>
            </div>
            <div style="font-size:24px; font-weight:700; color:#16a34a;">
                Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
            </div>
            <div style="font-size:12px; color:#6b7280; margin-top:6px;">
                Total tagihan lunas bulan ini
            </div>
        </div>

        {{-- Total Pendapatan Tahun Ini --}}
        <div class="stat-card">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                <span style="font-size:20px;">📈</span>
                <span style="font-size:13px; font-weight:600; color:#2563eb;">Total Pendapatan {{ $tahunIni }}</span>
            </div>
            <div style="font-size:24px; font-weight:700; color:#2563eb;">
                Rp {{ number_format($totalPendapatanTahunIni, 0, ',', '.') }}
            </div>
            <div style="font-size:12px; color:#6b7280; margin-top:6px;">
                Akumulasi pendapatan tahun {{ $tahunIni }}
            </div>
        </div>

        {{-- Belum Lunas Bulan Ini --}}
        <div class="stat-card">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                <span style="font-size:20px;">⚠️</span>
                <span style="font-size:13px; font-weight:600; color:#dc2626;">Belum Lunas Bulan {{ $bulanIni }}</span>
            </div>
            <div style="font-size:24px; font-weight:700; color:#dc2626;">
                Rp {{ number_format($totalBelumLunasBulanIni, 0, ',', '.') }}
            </div>
            <div style="font-size:12px; color:#6b7280; margin-top:6px;">
                Total tagihan belum dibayar bulan ini
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="chart-card">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div style="background:#f0fdf4; border-radius:10px; width:42px; height:42px; display:flex; align-items:center; justify-content:center; font-size:20px;">📊</div>
            <div>
                <div style="font-weight:700; font-size:15px; color:#111827;">Grafik Pendapatan {{ $tahunIni }}</div>
                <div style="font-size:13px; color:#6b7280;">Data tagihan lunas per bulan</div>
            </div>
        </div>
        <canvas id="grafikPendapatan" style="width:100%; height:300px;"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('grafikPendapatan').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! $chartLabels !!},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {!! $chartData !!},
                        backgroundColor: 'rgba(22, 163, 74, 0.7)',
                        borderColor: 'rgba(22, 163, 74, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.raw.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'jt';
                                    if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'rb';
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-filament-panels::page>