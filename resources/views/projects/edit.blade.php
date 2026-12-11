<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Proyek — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #f1f5f9 100%);
            min-height: 100vh;
        }
        .form-card {
            border: 1px solid rgba(248, 113, 113, 0.25);
            border-radius: 16px;
            box-shadow: 0 16px 32px -12px rgba(185, 28, 28, 0.18);
            overflow: hidden;
        }
        .btn-red-glow {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #fff;
            border: none;
            font-weight: 700;
            box-shadow: 0 8px 20px -4px rgba(220, 38, 38, 0.45);
        }
        .btn-red-glow:hover { color: #fff; transform: translateY(-1px); }
    </style>
</head>
<body>
    @php
        $todayDate = now()->toDateString();
        $currentDeadline = old('deadline', optional($project->effective_deadline)->format('Y-m-d'));
        $currentStart = old('start_date', optional($project->start_date)->format('Y-m-d'));
        $currentStatus = old('status', $project->computed_status_key);
        $currentProgress = old('progress', $project->progress);
        $currentCompleted = (bool) old('is_completed', $project->is_completed);
        $rawBudget = preg_replace('/[^0-9]/', '', (string) old('budget', (int) ($project->budget ?? 0)));
        $formattedBudget = $rawBudget !== '' ? number_format((int) $rawBudget, 0, ',', '.') : '0';
    @endphp

    <div class="page py-5">
        <div class="container-lg">
            <div class="mb-3 d-flex flex-wrap justify-content-between gap-2">
                <div class="d-flex gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Dashboard
                    </a>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-eye me-1"></i> Detail & Modul Proyek
                    </a>
                </div>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="ti ti-trash me-1"></i> Hapus Proyek
                    </button>
                </form>
            </div>

            <div class="card form-card bg-white">
                <div class="card-header bg-red text-white py-3">
                    <h3 class="card-title text-white fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="ti ti-pencil"></i> Edit Proyek — {{ $project->name }}
                    </h3>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('projects.update', $project) }}" method="POST" id="editProjectForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Proyek <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $project->name) }}" class="form-control" required autofocus>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Klien</label>
                                <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}" class="form-control">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nilai Proyek (Rp)</label>
                                <input type="text" inputmode="numeric" id="budgetInput" name="budget" value="{{ $formattedBudget }}" class="form-control" autocomplete="off">
                                <div class="form-text text-secondary fst-italic" id="budgetTerbilang">nol rupiah</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" id="startDateInput" name="start_date" value="{{ $currentStart }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Target / Deadline</label>
                                <input type="date" id="deadlineInput" name="deadline" value="{{ $currentDeadline }}" min="{{ $todayDate }}" class="form-control">
                                <div class="form-text text-danger d-none" id="dateWarning">
                                    Tanggal deadline tidak boleh hari, bulan, atau tahun yang sudah lewat.
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" id="statusSelect" class="form-select">
                                    <option value="rencana" {{ $currentStatus === 'rencana' ? 'selected' : '' }}>Rencana</option>
                                    <option value="berjalan" {{ $currentStatus === 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                    <option value="selesai" {{ $currentStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="terlambat" {{ $currentStatus === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Progres (%)</label>
                                <input type="number" min="0" max="100" id="progressInput" name="progress" value="{{ $currentProgress }}" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <label class="form-check mb-2">
                                    <input type="checkbox" id="completedCheck" name="is_completed" value="1" class="form-check-input" {{ $currentCompleted ? 'checked' : '' }}>
                                    <span class="form-check-label fw-semibold">Tandai sudah selesai</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi Proyek</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-red-glow fw-semibold px-4">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const budgetInput = document.getElementById('budgetInput');
            const budgetTerbilang = document.getElementById('budgetTerbilang');
            const deadlineInput = document.getElementById('deadlineInput');
            const statusSelect = document.getElementById('statusSelect');
            const progressInput = document.getElementById('progressInput');
            const completedCheck = document.getElementById('completedCheck');
            const warningEl = document.getElementById('dateWarning');
            const formEl = document.getElementById('editProjectForm');

            function formatThousandsDot(val) {
                const digits = (val || '').replace(/\D/g, '');
                if (!digits) return '';
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function terbilangIndonesia(num) {
                num = Math.floor(Number(num) || 0);
                if (num === 0) return 'nol';
                const satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
                function baca(n) {
                    n = Math.floor(n);
                    if (n < 12) return satuan[n];
                    if (n < 20) return baca(n - 10) + ' belas';
                    if (n < 100) return baca(n / 10) + ' puluh' + (n % 10 !== 0 ? ' ' + baca(n % 10) : '');
                    if (n < 200) return 'seratus' + (n % 100 !== 0 ? ' ' + baca(n % 100) : '');
                    if (n < 1000) return baca(n / 100) + ' ratus' + (n % 100 !== 0 ? ' ' + baca(n % 100) : '');
                    if (n < 2000) return 'seribu' + (n % 1000 !== 0 ? ' ' + baca(n % 1000) : '');
                    if (n < 1000000) return baca(n / 1000) + ' ribu' + (n % 1000 !== 0 ? ' ' + baca(n % 1000) : '');
                    if (n < 1000000000) return baca(n / 1000000) + ' juta' + (n % 1000000 !== 0 ? ' ' + baca(n % 1000000) : '');
                    if (n < 1000000000000) return baca(n / 1000000000) + ' miliar' + (n % 1000000000 !== 0 ? ' ' + baca(n % 1000000000) : '');
                    return baca(n / 1000000000000) + ' triliun' + (n % 1000000000000 !== 0 ? ' ' + baca(n % 1000000000000) : '');
                }
                return baca(num).replace(/\s+/g, ' ').trim();
            }

            function updateBudgetDisplay() {
                if (!budgetInput) return;
                const rawDigits = (budgetInput.value || '').replace(/\D/g, '');
                budgetInput.value = formatThousandsDot(rawDigits);
                if (budgetTerbilang) {
                    const angka = rawDigits ? Number(rawDigits) : 0;
                    budgetTerbilang.textContent = terbilangIndonesia(angka) + ' rupiah';
                }
            }

            if (budgetInput) {
                updateBudgetDisplay();
                budgetInput.addEventListener('input', updateBudgetDisplay);
                budgetInput.addEventListener('blur', function () {
                    if (!this.value.trim()) this.value = '0';
                    updateBudgetDisplay();
                });
            }

            completedCheck?.addEventListener('change', function () {
                if (this.checked) {
                    if (progressInput) progressInput.value = 100;
                    if (statusSelect) statusSelect.value = 'selesai';
                } else if (progressInput && Number(progressInput.value) === 100) {
                    progressInput.value = 50;
                    if (statusSelect && statusSelect.value === 'selesai') statusSelect.value = 'berjalan';
                }
            });

            statusSelect?.addEventListener('change', function () {
                if (this.value === 'selesai') {
                    if (completedCheck) completedCheck.checked = true;
                    if (progressInput) progressInput.value = 100;
                } else if (completedCheck) {
                    completedCheck.checked = false;
                }
            });

            const now = new Date();
            const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
            if (deadlineInput) deadlineInput.setAttribute('min', todayStr);

            function enforceMin(inputEl) {
                if (!inputEl || !inputEl.value) return false;
                if (inputEl.value < todayStr) {
                    inputEl.value = todayStr;
                    return true;
                }
                return false;
            }

            ['change', 'input', 'blur'].forEach((ev) => {
                deadlineInput?.addEventListener(ev, function () {
                    if (enforceMin(deadlineInput)) warningEl?.classList.remove('d-none');
                });
            });

            formEl?.addEventListener('submit', function (e) {
                if (budgetInput) {
                    budgetInput.value = (budgetInput.value || '').replace(/\D/g, '') || '0';
                }
                if (enforceMin(deadlineInput)) {
                    e.preventDefault();
                    warningEl?.classList.remove('d-none');
                }
            });
        });
    </script>
</body>
</html>