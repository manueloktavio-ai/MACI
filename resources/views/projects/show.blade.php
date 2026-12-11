<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Proyek — {{ $project->name }} — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%);
            min-height: 100vh;
        }
        .maci-card {
            border: 1px solid rgba(248, 113, 113, 0.22);
            border-radius: 16px;
            box-shadow: 0 12px 24px -12px rgba(185, 28, 28, 0.14);
        }
    </style>
</head>
<body>
    <div class="page py-4">
        <div class="container-xl">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <a href="{{ route('projects.index') }}" class="btn btn-outline-danger btn-sm">
                    <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                <div class="d-flex gap-2">
                    <form action="{{ route('projects.toggle-complete', $project) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $project->is_completed ? 'btn-outline-secondary' : 'btn-success' }}">
                            <i class="ti ti-check me-1"></i> {{ $project->is_completed ? 'Batalkan Selesai' : 'Tandai Selesai' }}
                        </button>
                    </form>
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-red fw-semibold">
                        <i class="ti ti-pencil me-1"></i> Edit Proyek
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success bg-white border-0 shadow-sm mb-4">
                    <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                </div>
            @endif

            <div class="card maci-card bg-white mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <span class="badge {{ $project->computed_status_badge_class }} mb-2">{{ $project->computed_status_label }}</span>
                            <h1 class="fw-bold text-dark mb-1">{{ $project->name }}</h1>
                            <div class="text-secondary">{{ $project->description ?: 'Tidak ada deskripsi proyek.' }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-secondary small fw-bold text-uppercase">Nilai Proyek</div>
                            <div class="h2 fw-bold text-red mb-0">Rp {{ number_format((float) ($project->budget ?? 0), 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2 pt-3 border-top">
                        <div class="col-md-3">
                            <div class="text-secondary small">Klien</div>
                            <div class="fw-semibold">{{ $project->client_name ?: '-' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-secondary small">Tanggal Mulai</div>
                            <div class="fw-semibold">{{ optional($project->start_date)->format('d M Y') ?: '-' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-secondary small">Target / Deadline</div>
                            <div class="fw-semibold text-red">{{ optional($project->effective_deadline)->format('d M Y') ?: '-' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-secondary small mb-1">Progres Keseluruhan ({{ $project->progress }}%)</div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-red" style="width: {{ $project->progress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cards mb-4">
                <div class="col-lg-7">
                    <div class="card maci-card bg-white h-100">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Tugas per Proyek & Penanggung Jawab</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('projects.tasks.store', $project) }}" method="POST" class="row g-2 mb-3">
                                @csrf
                                <div class="col-md-5">
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Nama tugas..." required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="assignee_name" class="form-control form-control-sm" placeholder="Penanggung jawab...">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-sm btn-red w-100 fw-semibold">+ Tugas</button>
                                </div>
                            </form>

                            <div class="list-group list-group-flush">
                                @forelse ($project->tasks as $task)
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <div class="fw-semibold {{ $task->is_completed ? 'text-decoration-line-through text-secondary' : '' }}">
                                                {{ $task->title }}
                                            </div>
                                            <div class="text-secondary small">
                                                PJ: <strong>{{ $task->assignee_name ?: 'Belum ditentukan' }}</strong>
                                                <span class="badge {{ $task->is_completed ? 'bg-green-lt text-green' : 'bg-blue-lt text-blue' }} ms-1">
                                                    {{ $task->is_completed ? 'Selesai' : 'Berjalan' }}
                                                </span>
                                            </div>
                                        </div>
                                        <form action="{{ route('projects.tasks.toggle', [$project, $task]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $task->is_completed ? 'btn-outline-secondary' : 'btn-success' }}">
                                                {{ $task->is_completed ? 'Batal' : 'Selesai' }}
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="text-secondary small py-2">Belum ada tugas pada proyek ini.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card maci-card bg-white h-100">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Anggota / Penanggung Jawab Proyek</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('projects.members.store', $project) }}" method="POST" class="row g-2 mb-3">
                                @csrf
                                <div class="col-md-6">
                                    <input type="text" name="member_name" class="form-control form-control-sm" placeholder="Nama anggota..." required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="role_title" class="form-control form-control-sm" placeholder="Peran (mis. PJ)">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-sm btn-red w-100 fw-semibold">+</button>
                                </div>
                            </form>

                            <ul class="list-unstyled mb-0">
                                @forelse ($project->members as $member)
                                    <li class="d-flex justify-content-between py-2 border-bottom small">
                                        <span class="fw-semibold">{{ $member->member_name }}</span>
                                        <span class="badge bg-red-lt text-red">{{ $member->role_title }}</span>
                                    </li>
                                @empty
                                    <li class="text-secondary small">Belum ada anggota terdaftar.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cards">
                <div class="col-lg-4">
                    <div class="card maci-card bg-white h-100">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Milestone</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('projects.milestones.store', $project) }}" method="POST" class="row g-2 mb-3">
                                @csrf
                                <div class="col-7">
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul milestone..." required>
                                </div>
                                <div class="col-3">
                                    <input type="number" name="progress" min="0" max="100" value="50" class="form-control form-control-sm" title="Progres (%)" required>
                                </div>
                                <div class="col-2">
                                    <button type="submit" class="btn btn-sm btn-red w-100 fw-semibold">+</button>
                                </div>
                            </form>

                            @forelse ($project->milestones as $ms)
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small fw-semibold">
                                        <span>{{ $ms->title }}</span>
                                        <span>{{ $ms->progress }}%</span>
                                    </div>
                                    <div class="progress progress-xs mt-1">
                                        <div class="progress-bar bg-red" style="width: {{ $ms->progress }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-secondary small">Belum ada milestone.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card maci-card bg-white h-100">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Lampiran Dokumen</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('projects.attachments.store', $project) }}" method="POST" class="row g-2 mb-3">
                                @csrf
                                <div class="col-6">
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Nama dokumen..." required>
                                </div>
                                <div class="col-4">
                                    <input type="text" name="file_url" class="form-control form-control-sm" placeholder="Link / catatan...">
                                </div>
                                <div class="col-2">
                                    <button type="submit" class="btn btn-sm btn-red w-100 fw-semibold">+</button>
                                </div>
                            </form>

                            @forelse ($project->attachments as $att)
                                <div class="py-2 border-bottom small">
                                    <div class="fw-semibold"><i class="ti ti-paperclip me-1 text-red"></i>{{ $att->title }}</div>
                                    @if ($att->file_url)
                                        <div class="text-secondary text-truncate">{{ $att->file_url }}</div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-secondary small">Belum ada lampiran dokumen.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card maci-card bg-white h-100">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title fw-bold mb-0">Log Aktivitas</h3>
                        </div>
                        <div class="card-body">
                            @forelse ($project->activityLogs->take(8) as $log)
                                <div class="py-2 border-bottom small">
                                    <div class="fw-semibold text-dark">{{ $log->action }}</div>
                                    <div class="text-secondary">{{ $log->description }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $log->created_at?->diffForHumans() }}</div>
                                </div>
                            @empty
                                <div class="text-secondary small">Belum ada aktivitas tercatat.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>