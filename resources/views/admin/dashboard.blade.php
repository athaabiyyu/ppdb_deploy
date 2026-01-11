@extends('layouts.app_admin')

@section('title', "Dashboard | Yayasan Mamba'ul Ma'arif")

@section('content')

    <!-- ================== MAIN CONTENT ================== -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        
        @include('components.header-admin', [
            'title' => 'Dashboard Admin',
            'description' => 'Selamat datang di panel administrasi PPDB Online'
        ])

        <!-- Stats Cards Component -->
        @include('components.stats-cards', [
            'counts' => $counts
        ])

        <!-- Chart Section Component - Statistik Keseluruhan -->
        @include('components.chart-section', [
            'lembagaCounts' => $lembagaCounts,
            'chartTitle' => 'Statistik Semua Pendaftaran',
            'chartSubtitle' => 'Data jumlah pendaftar per lembaga (gabungan semua prioritas)',
            'chartId' => 'chart-overall'
        ])

        <!-- Chart Section Component - Pilihan Prioritas 1 -->
        <div class="mt-8">
            @include('components.chart-section', [
                'lembagaCounts' => $pilihan1Counts,
                'chartTitle' => 'Statistik Lembaga Prioritas ke-1',
                'chartSubtitle' => 'Data lembaga yang dijadikan pilihan utama pendaftar',
                'chartId' => 'chart-prioritas-1'
            ])
        </div>

        <!-- Chart Section Component - Pilihan Prioritas 2 -->
        <div class="mt-8">
            @include('components.chart-section', [
                'lembagaCounts' => $pilihan2Counts,
                'chartTitle' => 'Statistik Lembaga Prioritas ke-2',
                'chartSubtitle' => 'Data lembaga yang dijadikan pilihan alternatif pendaftar',
                'chartId' => 'chart-prioritas-2'
            ])
        </div>

    </div>
    <!-- ================== END MAIN CONTENT ================== -->
@endsection

@push('scripts')
<script>
    // ===== CHART DATA - STATISTIK KESELURUHAN =====
    const chartDataOverall = {
        all: {
            labels: [
                @foreach ($lembagaCounts as $lembaga => $count)
                    {!! json_encode($lembaga) !!},
                @endforeach
            ],
            data: [
                @foreach ($lembagaCounts as $lembaga => $count)
                    {{ $count }},
                @endforeach
            ],
            colors: [
                @foreach ($lembagaCounts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}',
                @endforeach
            ],
            borderColors: [
                @foreach ($lembagaCounts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}',
                @endforeach
            ],
        },
        @foreach ($lembagaCounts as $lembaga => $count)
            {!! json_encode($lembaga) !!}: {
                labels: [{!! json_encode($lembaga) !!}],
                data: [{{ $count }}],
                colors: [
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}'
                ],
                borderColors: [
                    @php
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}'
                ]
            },
        @endforeach
    };

    // ===== CHART DATA - PILIHAN PRIORITAS 1 =====
    const chartDataPrioritas1 = {
        all: {
            labels: [
                @foreach ($pilihan1Counts as $lembaga => $count)
                    {!! json_encode($lembaga) !!},
                @endforeach
            ],
            data: [
                @foreach ($pilihan1Counts as $lembaga => $count)
                    {{ $count }},
                @endforeach
            ],
            colors: [
                @foreach ($pilihan1Counts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}',
                @endforeach
            ],
            borderColors: [
                @foreach ($pilihan1Counts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}',
                @endforeach
            ],
        },
        @foreach ($pilihan1Counts as $lembaga => $count)
            {!! json_encode($lembaga) !!}: {
                labels: [{!! json_encode($lembaga) !!}],
                data: [{{ $count }}],
                colors: [
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}'
                ],
                borderColors: [
                    @php
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}'
                ]
            },
        @endforeach
    };

    // ===== CHART DATA - PILIHAN PRIORITAS 2 =====
    const chartDataPrioritas2 = {
        all: {
            labels: [
                @foreach ($pilihan2Counts as $lembaga => $count)
                    {!! json_encode($lembaga) !!},
                @endforeach
            ],
            data: [
                @foreach ($pilihan2Counts as $lembaga => $count)
                    {{ $count }},
                @endforeach
            ],
            colors: [
                @foreach ($pilihan2Counts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}',
                @endforeach
            ],
            borderColors: [
                @foreach ($pilihan2Counts as $lembaga => $count)
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}',
                @endforeach
            ],
        },
        @foreach ($pilihan2Counts as $lembaga => $count)
            {!! json_encode($lembaga) !!}: {
                labels: [{!! json_encode($lembaga) !!}],
                data: [{{ $count }}],
                colors: [
                    @php
                        $colorData = \App\Helpers\ChartHelper::getJenjangColor($lembaga);
                        $color = $colorData['color'];
                    @endphp
                        '{{ $color }}'
                ],
                borderColors: [
                    @php
                        $borderColor = $colorData['borderColor'];
                    @endphp
                        '{{ $borderColor }}'
                ]
            },
        @endforeach
    };

    // Plugin untuk membuat label menjadi multi-baris
    const labelPlugin = {
        id: 'customCanvasBackgroundColor',
        afterDatasetsDraw(chart) {
            const ctx = chart.ctx;
            const xAxis = chart.scales.x;
            const yAxis = chart.scales.y;
            
            xAxis.ticks.forEach((tick, index) => {
                const label = chart.data.labels[index];
                const x = xAxis.getPixelForTick(index);
                const y = yAxis.bottom + 25;
                
                const maxWidth = xAxis.width / chart.data.labels.length - 20;
                
                ctx.save();
                ctx.font = '13px bold Arial';
                ctx.textAlign = 'center';
                ctx.fillStyle = '#374151';
                
                const words = label.split(' ');
                let line = '';
                let lineHeight = 14;
                let lines = [];
                
                words.forEach(word => {
                    const testLine = line + (line ? ' ' : '') + word;
                    const metrics = ctx.measureText(testLine);
                    
                    if (metrics.width > maxWidth && line) {
                        lines.push(line);
                        line = word;
                    } else {
                        line = testLine;
                    }
                });
                if (line) lines.push(line);
                
                lines.forEach((textLine, lineIndex) => {
                    ctx.fillText(textLine, x, y + (lineIndex * lineHeight));
                });
                
                ctx.restore();
            });
        }
    };

    // ===== INISIALISASI CHART 1 - KESELURUHAN =====
    const ctx1 = document.getElementById('chart-overall');
    let chart1 = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: chartDataOverall.all.labels,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: chartDataOverall.all.data,
                backgroundColor: chartDataOverall.all.colors,
                borderColor: chartDataOverall.all.borderColors,
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        plugins: [labelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                    ticks: {
                        font: { size: 12 },
                        stepSize: 1,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { display: false }
                }
            },
            layout: { padding: { bottom: 80 } }
        }
    });

    // ===== INISIALISASI CHART 2 - PRIORITAS 1 =====
    const ctx2 = document.getElementById('chart-prioritas-1');
    let chart2 = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: chartDataPrioritas1.all.labels,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: chartDataPrioritas1.all.data,
                backgroundColor: chartDataPrioritas1.all.colors,
                borderColor: chartDataPrioritas1.all.borderColors,
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        plugins: [labelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                    ticks: {
                        font: { size: 12 },
                        stepSize: 1,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { display: false }
                }
            },
            layout: { padding: { bottom: 80 } }
        }
    });

    // ===== INISIALISASI CHART 3 - PRIORITAS 2 =====
    const ctx3 = document.getElementById('chart-prioritas-2');
    let chart3 = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: chartDataPrioritas2.all.labels,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: chartDataPrioritas2.all.data,
                backgroundColor: chartDataPrioritas2.all.colors,
                borderColor: chartDataPrioritas2.all.borderColors,
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        plugins: [labelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                    ticks: {
                        font: { size: 12 },
                        stepSize: 1,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { display: false }
                }
            },
            layout: { padding: { bottom: 80 } }
        }
    });

    // ===== EVENT LISTENERS UNTUK DROPDOWN =====
    function setupDropdownListener(selectId, chartInstance, chartData) {
        const selectElement = document.getElementById(selectId);
        
        if (selectElement) {
            selectElement.addEventListener('change', function(e) {
                const selected = e.target.value;
                const data = chartData[selected];

                if (data) {
                    chartInstance.data.labels = data.labels;
                    chartInstance.data.datasets[0].data = data.data;
                    chartInstance.data.datasets[0].backgroundColor = data.colors;
                    chartInstance.data.datasets[0].borderColor = data.borderColors;
                    chartInstance.update();
                }
            });
        }
    }

    // Setup listeners untuk ketiga charts
    setupDropdownListener('lembagaSelect-chart-overall', chart1, chartDataOverall);
    setupDropdownListener('lembagaSelect-chart-prioritas-1', chart2, chartDataPrioritas1);
    setupDropdownListener('lembagaSelect-chart-prioritas-2', chart3, chartDataPrioritas2);
</script>
@endpush