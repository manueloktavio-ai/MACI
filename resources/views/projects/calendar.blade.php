<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalender Proyek — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body { background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%); min-height: 100vh; }
        .maci-card { border: 1px solid rgba(248, 113, 113, 0.22); border-top: 3px solid #dc2626; border-radius: 16px; background: #fff; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); grid-auto-rows: 52px; gap: 6px; width: 100%; }
        .cal-day-header { display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: #64748b; }
        .cal-cell {
            width: 100%; height: 100%; min-height: 0; box-sizing: border-box; border-radius: 10px;
            border: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-weight: 600; font-size: 0.9rem; cursor: pointer; background: #fff; color: #1e293b; padding: 0;
        }
        .cal-cell:not(.empty):hover { border-color: #ef4444; background: #fff5f5; }
        .cal-cell.empty { background: transparent; border-color: transparent; cursor: default; }
        .cal-cell.is-today {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            border-color: #dc2626; color: #fff;
            box-shadow: 0 6px 14px -4px rgba(220, 38, 38, 0.55);
        }
        .cal-dot { width: 6px; height: 6px; border-radius: 999px; background: #dc2626; margin-top: 3px; }
        .cal-cell.is-today .cal-dot { background: #fde047; }
        .legend-box-today { display: inline-block; width: 12px; height: 12px; border-radius: 3px; background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); vertical-align: -1px; }
        .legend-dot-project { display: inline-block; width: 7px; height: 7px; border-radius: 999px; background: #dc2626; vertical-align: 1px; }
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
                            <h1 class="page-title fw-bold text-dark mb-1">Kalender Target & Jadwal Proyek</h1>
                            <div class="text-secondary small">
                                <span class="legend-box-today me-1"></span> Hari ini
                                <span class="mx-1">·</span>
                                <span class="legend-dot-project me-1"></span> Ada proyek pada tanggal tersebut
                            </div>
                        </div>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-danger btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>

                    <div class="row row-cards">
                        <div class="col-lg-6">
                            <div class="card maci-card h-100">
                                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                                    <h3 class="card-title fw-bold mb-0" id="calendarMonthLabel">Kalender</h3>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-danger" id="prevMonthBtn"><i class="ti ti-chevron-left"></i></button>
                                        <button type="button" class="btn btn-outline-danger" id="todayMonthBtn">Hari Ini</button>
                                        <button type="button" class="btn btn-outline-danger" id="nextMonthBtn"><i class="ti ti-chevron-right"></i></button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="cal-grid mb-1">
                                        <div class="cal-day-header">Min</div><div class="cal-day-header">Sen</div><div class="cal-day-header">Sel</div>
                                        <div class="cal-day-header">Rab</div><div class="cal-day-header">Kam</div><div class="cal-day-header">Jum</div><div class="cal-day-header">Sab</div>
                                    </div>
                                    <div class="cal-grid" id="maciCalendarGrid"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card maci-card h-100">
                                <div class="card-header bg-white border-bottom">
                                    <h3 class="card-title fw-bold mb-0" id="selectedDateTitle">Pilih Tanggal pada Kalender</h3>
                                </div>
                                <div class="card-body" id="selectedDateDetail">
                                    <p class="text-secondary small mb-3">Klik tanggal bertitik untuk melihat daftar proyek yang jatuh pada tanggal tersebut.</p>
                                    <div class="list-group list-group-flush">
                                        @forelse ($projects as $p)
                                            <a href="{{ route('projects.show', $p) }}" class="list-group-item list-group-item-action px-0 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $p->name }}</div>
                                                    <div class="text-secondary small">
                                                        Target: {{ optional($p->effective_deadline)->format('d M Y') ?: '-' }} · Klien: {{ $p->client_name ?: '-' }}
                                                    </div>
                                                </div>
                                                <span class="badge {{ $p->computed_status_badge_class }}">{{ $p->computed_status_label }}</span>
                                            </a>
                                        @empty
                                            <div class="text-secondary small">Belum ada proyek terjadwal.</div>
                                        @endforelse
                                    </div>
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
            const events = @json($calendarEvents);
            const eventsByDate = {};
            events.forEach((ev) => {
                if (!eventsByDate[ev.date]) eventsByDate[ev.date] = [];
                eventsByDate[ev.date].push(ev);
            });

            const grid = document.getElementById('maciCalendarGrid');
            const monthLabel = document.getElementById('calendarMonthLabel');
            const selectedTitle = document.getElementById('selectedDateTitle');
            const selectedDetail = document.getElementById('selectedDateDetail');

            const realNow = new Date();
            const todayKey = `${realNow.getFullYear()}-${String(realNow.getMonth() + 1).padStart(2, '0')}-${String(realNow.getDate()).padStart(2, '0')}`;
            let current = new Date(realNow.getFullYear(), realNow.getMonth(), 1);
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            function renderCalendar() {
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
                        selectedTitle.textContent = `Proyek pada ${key}${isToday ? ' (Hari Ini)' : ''}`;
                        if (!items.length) {
                            selectedDetail.innerHTML = `<div class="text-secondary small">Tidak ada proyek dengan target pada tanggal ini.</div>`;
                            return;
                        }
                        selectedDetail.innerHTML = items.map((item) => `
                            <div class="p-3 border rounded-3 mb-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="${item.url}" class="fw-bold text-dark text-decoration-none">${item.name}</a>
                                    <div class="text-secondary small">Klien: ${item.client} · Progres: ${item.progress}%</div>
                                </div>
                                <span class="badge bg-red-lt text-red">${item.status}</span>
                            </div>
                        `).join('');
                    });
                    grid.appendChild(cell);
                }
            }

            document.getElementById('prevMonthBtn')?.addEventListener('click', () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
            document.getElementById('todayMonthBtn')?.addEventListener('click', () => { current = new Date(realNow.getFullYear(), realNow.getMonth(), 1); renderCalendar(); });
            document.getElementById('nextMonthBtn')?.addEventListener('click', () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });
            renderCalendar();
        });
    </script>
</body>
</html>