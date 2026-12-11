<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Infografis Proyek — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        body { background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%); min-height: 100vh; }
        .maci-card { border: 1px solid rgba(248, 113, 113, 0.22); border-top: 3px solid #dc2626; border-radius: 16px; background: #fff; }
    </style>
</head>
<body>
    <div class="page">
        @include('projects.partials.navbar')

        <div class="page-wrapper">
            <div class="page-body pt-4 pb-5">
                <div class="container-xl">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h1 class="page-title fw-bold text-dark mb-1">Infografis & Analitik Proyek</h1>
                            <div class="text-secondary small">Visualisasi jumlah proyek per status dan nilai anggaran per status.</div>
                        </div>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-danger btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>

                    <div class="row row-cards mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Total Proyek</div>
                                <div class="display-6 fw-bold text-red mt-1">{{ $stats['total'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Rata-rata Progres</div>
                                <div class="display-6 fw-bold text-dark mt-1">{{ $stats['avg_progress'] }}%</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Proyek Selesai</div>
                                <div class="display-6 fw-bold text-success mt-1">{{ $stats['selesai'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Proyek Terlambat</div>
                                <div class="display-6 fw-bold text-danger mt-1">{{ $stats['terlambat'] }}</div>
                            </div></div>
                        </div>
                    </div>

                    <div class="row row-cards">
                        <div class="col-lg-6">
                            <div class="card maci-card h-100">
                                <div class="card-header bg-white border-bottom">
                                    <h3 class="card-title fw-bold mb-0">Jumlah Proyek per Status</h3>
                                </div>
                                <div class="card-body">
                                    <div id="countByStatusChart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card maci-card h-100">
                                <div class="card-header bg-white border-bottom">
                                    <h3 class="card-title fw-bold mb-0">Nilai Proyek (Rp) per Status</h3>
                                </div>
                                <div class="card-body">
                                    <div id="budgetByStatusChart"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.ApexCharts) return;

            new ApexCharts(document.getElementById('countByStatusChart'), {
                chart: { type: 'bar', height: 280, toolbar: { show: false } },
                series: [{
                    name: 'Jumlah Proyek',
                    data: [{{ $stats['rencana'] }}, {{ $stats['berjalan'] }}, {{ $stats['selesai'] }}, {{ $stats['terlambat'] }}]
                }],
                xaxis: { categories: ['Rencana', 'Berjalan', 'Selesai', 'Terlambat'] },
                colors: ['#dc2626'],
                plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } }
            }).render();

            new ApexCharts(document.getElementById('budgetByStatusChart'), {
                chart: { type: 'donut', height: 280 },
                series: [
                    {{ $budgetByStatus['rencana'] }},
                    {{ $budgetByStatus['berjalan'] }},
                    {{ $budgetByStatus['selesai'] }},
                    {{ $budgetByStatus['terlambat'] }}
                ],
                labels: ['Rencana', 'Berjalan', 'Selesai', 'Terlambat'],
                colors: ['#f59e0b', '#2563eb', '#16a34a', '#dc2626']
            }).render();
        });
    </script>
</body>
</html> 