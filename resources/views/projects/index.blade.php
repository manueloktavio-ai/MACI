<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MACI — Command Center Proyek</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        body {
            background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%);
            min-height: 100vh;
        }
        .maci-banner {
            background: linear-gradient(125deg, #1f0606 0%, #991b1b 52%, #e11d48 100%);
            color: #fff;
            border-radius: 18px;
            padding: 1.8rem 2rem;
            box-shadow: 0 18px 36px -12px rgba(185, 28, 28, 0.42);
        }
        .stat-card {
            border: 1px solid rgba(248, 113, 113, 0.22);
            border-top: 3px solid #dc2626;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
        }
        .table-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 30px -14px rgba(15, 23, 42, 0.16);
        }
        .project-row { cursor: pointer; transition: background-color 0.15s ease; }
        .project-row:hover { background-color: #fff5f5 !important; }
        .btn-red-glow {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #fff;
            border: none;
            font-weight: 700;
            box-shadow: 0 8px 20px -4px rgba(220, 38, 38, 0.55);
        }
        .btn-red-glow:hover { color: #fff; transform: translateY(-1px); }
        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            grid-auto-rows: 46px;
            gap: 6px;
            width: 100%;
        }
        .cal-day-header {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            padding: 0;
        }
        .cal-cell {
            width: 100%;
            height: 100%;
            min-height: 0;
            box-sizing: border-box;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            background: #fff;
            color: #1e293b;
            padding: 0;
            transition: all 0.15s ease;
        }
        .cal-cell:not(.empty):hover {
            border-color: #ef4444;
            background: #fff5f5;
        }
        .cal-cell.empty {
            background: transparent;
            border-color: transparent;
            cursor: default;
        }
        .cal-cell.is-today {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            border-color: #dc2626;
            color: #fff;
            box-shadow: 0 6px 14px -4px rgba(220, 38, 38, 0.55);
        }
        .cal-cell.is-today:hover {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: #fff;
        }
        .cal-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #dc2626;
            margin-top: 3px;
        }
        .cal-cell.is-today .cal-dot {
            background: #fde047;
        }
        .legend-box-today {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 3px;
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            vertical-align: -1px;
        }
        .legend-dot-project {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #dc2626;
            vertical-align: 1px;
        }
    </style>
</head>
<body>
    <div class="page">
        @include('projects.partials.navbar')

        <div class="page-wrapper">
            <div class="page-body pt-4 pb-5">
                <div class="container-xl">
                    <div class="maci-banner mb-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-lg-8">
                                <div class="badge bg-white bg-opacity-15 text-white mb-2 px-3 py-1">
                                    <i class="ti ti-shield-check me-1"></i> Manajemen Proyek Terpadu MACI
                                </div>
                                <h1 class="page-title text-white fs-1 fw-bold mb-1">Dashboard Ringkasan Proyek</h1>
                                <p class="text-white-75 mb-0">
                                    Klik baris proyek untuk membuka detail tugas, penanggung jawab, milestone, lampiran, dan log aktivitas.
                                </p>
                            </div>
                            <div class="col-lg-4 text-lg-end">
                                <a href="{{ route('projects.create') }}" class="btn btn-red-glow btn-lg px-4 py-2">
                                    <i class="ti ti-folder-plus me-2"></i> Tambah Proyek
                                </a>
                            </div>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible bg-white border-0 shadow-sm mb-4" role="alert">
                            <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row row-cards mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card h-100">
                                <div class="card-body">
                                    <div class="text-secondary small fw-bold text-uppercase">Total Proyek</div>
                                    <div class="display-6 fw-bold text-red mt-1">{{ $stats['total'] }}</div>
                                    <div class="text-secondary small mt-1">Rata-rata progres: <strong>{{ $stats['avg_progress'] }}%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card h-100">
                                <div class="card-body">
                                    <div class="text-secondary small fw-bold text-uppercase">Rencana & Berjalan</div>
                                    <div class="display-6 fw-bold text-dark mt-1">{{ $stats['rencana'] + $stats['berjalan'] }}</div>
                                    <div class="text-secondary small mt-1">Rencana: {{ $stats['rencana'] }} · Berjalan: {{ $stats['berjalan'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card h-100">
                                <div class="card-body">
                                    <div class="text-secondary small fw-bold text-uppercase">Selesai / Terlambat</div>
                                    <div class="display-6 fw-bold text-success mt-1">{{ $stats['selesai'] }} <span class="fs-3 text-red">/ {{ $stats['terlambat'] }}</span></div>
                                    <div class="text-secondary small mt-1">Selesai vs Lewat Target</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card h-100">
                                <div class="card-body">
                                    <div class="text-secondary small fw-bold text-uppercase">Total Nilai Proyek</div>
                                    <div class="h2 fw-bold text-dark mt-2">Rp {{ number_format((float) $stats['total_budget'], 0, ',', '.') }}</div>
                                    <div class="text-secondary small mt-1">Tampil: <strong id="visibleProjectsCount">{{ $projects->count() }}</strong> proyek</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cards mb-4">
                        <div class="col-lg-5">
                            <div class="card stat-card h-100">
                                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="card-title fw-bold mb-0" id="calendarMonthLabel">Kalender Target</h3>
                                        <div class="text-secondary small">
                                            <span class="legend-box-today me-1"></span> Hari ini
                                            <span class="mx-1">·</span>
                                            <span class="legend-dot-project me-1"></span> Ada proyek
                                        </div>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-danger" id="prevMonthBtn" title="Bulan Sebelumnya"><i class="ti ti-chevron-left"></i></button>
                                        <button type="button" class="btn btn-outline-danger" id="todayMonthBtn" title="Bulan Ini">Hari Ini</button>
                                        <button type="button" class="btn btn-outline-danger" id="nextMonthBtn" title="Bulan Berikutnya"><i class="ti ti-chevron-right"></i></button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="cal-grid mb-1">
                                        <div class="cal-day-header">Min</div><div class="cal-day-header">Sen</div><div class="cal-day-header">Sel</div>
                                        <div class="cal-day-header">Rab</div><div class="cal-day-header">Kam</div><div class="cal-day-header">Jum</div><div class="cal-day-header">Sab</div>
                                    </div>
                                    <div class="cal-grid" id="maciCalendarGrid"></div>
                                    <div class="mt-3 p-3 rounded-3 bg-light">
                                        <div class="fw-bold small mb-1" id="selectedDateTitle">Pilih tanggal pada kalender</div>
                                        <div class="text-secondary small" id="selectedDateList">Klik tanggal bertitik untuk melihat proyek pada tanggal tersebut.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card stat-card h-100">
                                <div class="card-header bg-white border-bottom">
                                    <h3 class="card-title fw-bold mb-0">Infografis Distribusi Status Proyek</h3>
                                </div>
                                <div class="card-body">
                                    <div id="statusInfographicChart"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card table-card bg-white">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="row g-2 align-items-center w-100">
                                <div class="col-lg-7">
                                    <h3 class="card-title fw-bold mb-2">Daftar Proyek</h3>
                                    <div class="btn-group btn-group-sm flex-wrap" id="statusFilterGroup">
                                        <button type="button" class="btn btn-red active" data-status="all">Semua ({{ $stats['total'] }})</button>
                                        <button type="button" class="btn btn-outline-warning" data-status="rencana">Rencana ({{ $stats['rencana'] }})</button>
                                        <button type="button" class="btn btn-outline-primary" data-status="berjalan">Berjalan ({{ $stats['berjalan'] }})</button>
                                        <button type="button" class="btn btn-outline-success" data-status="selesai">Selesai ({{ $stats['selesai'] }})</button>
                                        <button type="button" class="btn btn-outline-danger" data-status="terlambat">Terlambat ({{ $stats['terlambat'] }})</button>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="input-group">
                                        <input type="text" id="projectSearchInput" class="form-control" placeholder="Cari proyek, klien, PJ, atau status...">
                                        <button type="button" class="btn btn-outline-secondary" id="resetFilterBtn" title="Reset Pencarian & Filter">
                                            <i class="ti ti-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-vcenter card-table mb-0" id="projectsTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Proyek, Klien & PJ</th>
                                        <th>Nilai</th>
                                        <th>Periode / Target</th>
                                        <th>Progres</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $i => $project)
                                        @php
                                            $target = $project->effective_deadline;
                                            $statusKey = $project->computed_status_key;
                                            $picNames = $project->members->pluck('member_name')->filter()->implode(', ');
                                        @endphp
                                        <tr
                                            class="project-row"
                                            data-status="{{ $statusKey }}"
                                            data-search="{{ strtolower($project->name . ' ' . ($project->client_name ?? '') . ' ' . $picNames . ' ' . $project->computed_status_label) }}"
                                            onclick="window.location='{{ route('projects.show', $project) }}'"
                                        >
                                            <td>{{ $i + 1 }}</td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $project->name }}</div>
                                                <div class="text-secondary small">
                                                    Klien: <strong>{{ $project->client_name ?: '-' }}</strong>
                                                    @if ($picNames) · PJ: <strong>{{ $picNames }}</strong> @endif
                                                </div>
                                                <div class="text-muted small">
                                                    {{ $project->tasks->count() }} tugas · {{ $project->milestones->count() }} milestone
                                                </div>
                                            </td>
                                            <td class="fw-semibold">Rp {{ number_format((float) ($project->budget ?? 0), 0, ',', '.') }}</td>
                                            <td class="small">
                                                <div>Mulai: {{ optional($project->start_date)->format('d M Y') ?: '-' }}</div>
                                                <div class="text-red fw-semibold">Target: {{ $target ? $target->format('d M Y') : '-' }}</div>
                                            </td>
                                            <td style="min-width: 130px;">
                                                <div class="small fw-semibold mb-1">{{ $project->progress }}%</div>
                                                <div class="progress progress-xs">
                                                    <div class="progress-bar bg-red" style="width: {{ $project->progress }}%"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $project->computed_status_badge_class }}">
                                                    {{ $project->computed_status_label }}
                                                </span>
                                            </td>
                                            <td class="text-end" onclick="event.stopPropagation();">
                                                <div class="btn-list flex-nowrap justify-content-end">
                                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-danger" title="Detail & Modul">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-dark" title="Edit Proyek">
                                                        <i class="ti ti-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="fw-bold text-dark fs-4 mb-2">Belum ada proyek</div>
                                                <div class="text-secondary small mb-3">Mulai buat proyek pertama kamu untuk melacak progres, tugas, dan target.</div>
                                                <a href="{{ route('projects.create') }}" class="btn btn-red-glow">Tambah Proyek Pertama</a>
                                            </td>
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

    @php
        $calendarEvents = $projects->map(function ($p) {
            $d = $p->effective_deadline;
            return $d ? [
                'date' => $d->format('Y-m-d'),
                'name' => $p->name . ' [' . $p->computed_status_label . ']',
            ] : null;
        })->filter()->values();
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('projectSearchInput');
            const resetFilterBtn = document.getElementById('resetFilterBtn');
            const visibleCountEl = document.getElementById('visibleProjectsCount');
            const rows = Array.from(document.querySelectorAll('#projectsTable tbody tr.project-row'));
            const statusButtons = Array.from(document.querySelectorAll('#statusFilterGroup button'));
            let activeStatus = 'all';

            function applyFilter() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                let count = 0;
                rows.forEach((row) => {
                    const st = row.getAttribute('data-status') || '';
                    const hay = row.getAttribute('data-search') || '';
                    const ok = (activeStatus === 'all' || st === activeStatus) && (!q || hay.includes(q));
                    row.style.display = ok ? '' : 'none';
                    if (ok) count++;
                });
                if (visibleCountEl) visibleCountEl.textContent = count;
            }

            statusButtons.forEach((btn) => {
                btn.addEventListener('click', function () {
                    activeStatus = this.getAttribute('data-status') || 'all';
                    statusButtons.forEach((b) => b.classList.remove('active'));
                    this.classList.add('active');
                    applyFilter();
                });
            });

            searchInput?.addEventListener('input', applyFilter);
            resetFilterBtn?.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                activeStatus = 'all';
                statusButtons.forEach((b) => b.classList.toggle('active', b.getAttribute('data-status') === 'all'));
                applyFilter();
            });

            const events = @json($calendarEvents);
            const eventsByDate = {};
            events.forEach((ev) => {
                if (!eventsByDate[ev.date]) eventsByDate[ev.date] = [];
                eventsByDate[ev.date].push(ev.name);
            });

            const grid = document.getElementById('maciCalendarGrid');
            const monthLabel = document.getElementById('calendarMonthLabel');
            const selectedTitle = document.getElementById('selectedDateTitle');
            const selectedList = document.getElementById('selectedDateList');

            const realNow = new Date();
            const todayKey = `${realNow.getFullYear()}-${String(realNow.getMonth() + 1).padStart(2, '0')}-${String(realNow.getDate()).padStart(2, '0')}`;

            let current = new Date(realNow.getFullYear(), realNow.getMonth(), 1);
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            function renderCalendar() {
                if (!grid || !monthLabel) return;
                grid.innerHTML = '';
                const y = current.getFullYear();
                const m = current.getMonth();
                monthLabel.textContent = `${monthNames[m]} ${y}`;
                const firstDay = new Date(y, m, 1).getDay();
                const days = new Date(y, m + 1, 0).getDate();

                for (let i = 0; i < firstDay; i++) {
                    const empty = document.createElement('div');
                    empty.className = 'cal-cell empty';
                    grid.appendChild(empty);
                }
                for (let d = 1; d <= days; d++) {
                    const key = `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                    const items = eventsByDate[key] || [];
                    const isToday = key === todayKey;

                    const cell = document.createElement('div');
                    cell.className = 'cal-cell' + (isToday ? ' is-today' : '');
                    cell.innerHTML = `<span>${d}</span>` + (items.length ? `<span class="cal-dot"></span>` : '');
                    cell.addEventListener('click', () => {
                        selectedTitle.textContent = `Tanggal ${key}${isToday ? ' (Hari Ini)' : ''} — ${items.length} proyek`;
                        selectedList.innerHTML = items.length ? items.map((x) => `• <strong>${x}</strong>`).join('<br>') : 'Tidak ada proyek pada tanggal ini.';
                    });
                    grid.appendChild(cell);
                }
            }

            document.getElementById('prevMonthBtn')?.addEventListener('click', () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
            document.getElementById('todayMonthBtn')?.addEventListener('click', () => { current = new Date(realNow.getFullYear(), realNow.getMonth(), 1); renderCalendar(); });
            document.getElementById('nextMonthBtn')?.addEventListener('click', () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });
            renderCalendar();

            const chartEl = document.getElementById('statusInfographicChart');
            if (chartEl && window.ApexCharts) {
                new ApexCharts(chartEl, {
                    chart: { type: 'bar', height: 240, toolbar: { show: false } },
                    series: [{
                        name: 'Jumlah Proyek',
                        data: [
                            {{ $stats['rencana'] }},
                            {{ $stats['berjalan'] }},
                            {{ $stats['selesai'] }},
                            {{ $stats['terlambat'] }}
                        ]
                    }],
                    xaxis: { categories: ['Rencana', 'Berjalan', 'Selesai', 'Terlambat'] },
                    colors: ['#dc2626'],
                    plotOptions: { bar: { borderRadius: 6, columnWidth: '42%' } }
                }).render();
            }
        });
    </script>
</body>
</html>