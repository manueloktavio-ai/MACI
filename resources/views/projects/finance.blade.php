<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keuangan Proyek — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body { background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%); min-height: 100vh; }
        .maci-card { border: 1px solid rgba(248, 113, 113, 0.22); border-top: 3px solid #dc2626; border-radius: 16px; background: #fff; overflow: hidden; }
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
                            <h1 class="page-title fw-bold text-dark mb-1">Ringkasan Keuangan Proyek</h1>
                            <div class="text-secondary small">Rekap nilai kontrak proyek, nilai terealisasi (berdasarkan progres), dan rincian per proyek.</div>
                        </div>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-danger btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>

                    <div class="row row-cards mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Total Nilai Proyek</div>
                                <div class="h2 fw-bold text-dark mt-2">Rp {{ number_format($financeSummary['total_budget'], 0, ',', '.') }}</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Estimasi Terealisasi (Progres)</div>
                                <div class="h2 fw-bold text-success mt-2">Rp {{ number_format($financeSummary['weighted_earned'], 0, ',', '.') }}</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Nilai Proyek Selesai</div>
                                <div class="h2 fw-bold text-red mt-2">Rp {{ number_format($financeSummary['completed_budget'], 0, ',', '.') }}</div>
                            </div></div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card maci-card h-100"><div class="card-body">
                                <div class="text-secondary small fw-bold text-uppercase">Nilai Berjalan & Rencana</div>
                                <div class="h2 fw-bold text-primary mt-2">Rp {{ number_format($financeSummary['active_budget'], 0, ',', '.') }}</div>
                            </div></div>
                        </div>
                    </div>

                    <div class="card maci-card">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Rincian Anggaran per Proyek</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Proyek</th>
                                        <th>Klien</th>
                                        <th>Status</th>
                                        <th>Progres</th>
                                        <th class="text-end">Nilai Proyek</th>
                                        <th class="text-end">Estimasi Terealisasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $i => $p)
                                        @php
                                            $budget = (float) ($p->budget ?? 0);
                                            $earned = $budget * (((int) ($p->progress ?? 0)) / 100);
                                        @endphp
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td class="fw-bold">
                                                <a href="{{ route('projects.show', $p) }}" class="text-dark text-decoration-none">{{ $p->name }}</a>
                                            </td>
                                            <td>{{ $p->client_name ?: '-' }}</td>
                                            <td><span class="badge {{ $p->computed_status_badge_class }}">{{ $p->computed_status_label }}</span></td>
                                            <td>{{ $p->progress }}%</td>
                                            <td class="text-end fw-semibold">Rp {{ number_format($budget, 0, ',', '.') }}</td>
                                            <td class="text-end text-success fw-semibold">Rp {{ number_format($earned, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-secondary">Belum ada data keuangan proyek.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
</body>
</html>