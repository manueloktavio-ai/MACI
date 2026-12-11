<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::with(['members', 'tasks', 'milestones'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $projects->count(),
            'rencana' => $projects->where('computed_status_key', 'rencana')->count(),
            'berjalan' => $projects->where('computed_status_key', 'berjalan')->count(),
            'selesai' => $projects->where('computed_status_key', 'selesai')->count(),
            'terlambat' => $projects->where('computed_status_key', 'terlambat')->count(),
            'total_budget' => $projects->sum('budget'),
            'avg_progress' => $projects->count() > 0 ? (int) round($projects->avg('progress')) : 0,
        ];

        return view('projects.index', compact('projects', 'stats'));
    }

    public function calendar(Request $request): View
    {
        $projects = Project::with(['members', 'tasks', 'milestones'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $calendarEvents = $projects->map(function ($p) {
            $d = $p->effective_deadline;

            return $d ? [
                'id' => $p->id,
                'date' => $d->format('Y-m-d'),
                'name' => $p->name,
                'client' => $p->client_name ?: '-',
                'status' => $p->computed_status_label,
                'progress' => $p->progress,
                'url' => route('projects.show', $p),
            ] : null;
        })->filter()->values();

        return view('projects.calendar', compact('projects', 'calendarEvents'));
    }

    public function infographics(Request $request): View
    {
        $projects = Project::with(['members', 'tasks', 'milestones'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $projects->count(),
            'rencana' => $projects->where('computed_status_key', 'rencana')->count(),
            'berjalan' => $projects->where('computed_status_key', 'berjalan')->count(),
            'selesai' => $projects->where('computed_status_key', 'selesai')->count(),
            'terlambat' => $projects->where('computed_status_key', 'terlambat')->count(),
            'total_budget' => $projects->sum('budget'),
            'avg_progress' => $projects->count() > 0 ? (int) round($projects->avg('progress')) : 0,
        ];

        $budgetByStatus = [
            'rencana' => (float) $projects->where('computed_status_key', 'rencana')->sum('budget'),
            'berjalan' => (float) $projects->where('computed_status_key', 'berjalan')->sum('budget'),
            'selesai' => (float) $projects->where('computed_status_key', 'selesai')->sum('budget'),
            'terlambat' => (float) $projects->where('computed_status_key', 'terlambat')->sum('budget'),
        ];

        return view('projects.infographics', compact('projects', 'stats', 'budgetByStatus'));
    }

    public function finance(Request $request): View
    {
        $projects = Project::with(['members', 'tasks', 'milestones'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $totalBudget = (float) $projects->sum('budget');
        $completedBudget = (float) $projects->where('computed_status_key', 'selesai')->sum('budget');
        $activeBudget = (float) $projects->whereIn('computed_status_key', ['rencana', 'berjalan'])->sum('budget');
        $overdueBudget = (float) $projects->where('computed_status_key', 'terlambat')->sum('budget');

        $weightedEarned = (float) $projects->sum(function ($p) {
            return ((float) ($p->budget ?? 0)) * (((int) ($p->progress ?? 0)) / 100);
        });

        $financeSummary = [
            'total_budget' => $totalBudget,
            'completed_budget' => $completedBudget,
            'active_budget' => $activeBudget,
            'overdue_budget' => $overdueBudget,
            'weighted_earned' => $weightedEarned,
            'remaining_weighted' => max(0, $totalBudget - $weightedEarned),
        ];

        return view('projects.finance', compact('projects', 'financeSummary'));
    }

    public function create(): View
    {
        return view('projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'budget' => $request->filled('budget')
                ? preg_replace('/[^0-9]/', '', (string) $request->input('budget'))
                : 0,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'target_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', 'in:rencana,berjalan,selesai,terlambat'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_completed' => ['nullable', 'boolean'],
        ]);

        $effectiveDeadline = $validated['deadline'] ?? $validated['target_date'] ?? null;
        $isCompleted = $request->boolean('is_completed') || (($validated['status'] ?? '') === 'selesai');
        $progress = $isCompleted ? 100 : (int) ($validated['progress'] ?? 0);
        $status = $isCompleted ? 'selesai' : ($validated['status'] ?? ($progress > 0 ? 'berjalan' : 'rencana'));

        $project = Project::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'client_name' => $validated['client_name'] ?? null,
            'budget' => $validated['budget'] ?? 0,
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'target_date' => $validated['target_date'] ?? $effectiveDeadline,
            'deadline' => $effectiveDeadline,
            'due_date' => $effectiveDeadline,
            'status' => $status,
            'progress' => $progress,
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? now() : null,
        ]);

        if (! empty($validated['pic_name'])) {
            $project->members()->create([
                'member_name' => $validated['pic_name'],
                'role_title' => 'Penanggung Jawab',
            ]);
        }

        $this->logActivity($request, $project, 'Membuat Proyek', "Proyek \"{$project->name}\" dibuat dengan status {$project->computed_status_label}.");

        return redirect()->route('projects.show', $project)
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorizeOwner($request, $project);

        $project->load(['members', 'tasks', 'milestones', 'attachments', 'activityLogs.user']);

        return view('projects.show', compact('project'));
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorizeOwner($request, $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $request->merge([
            'budget' => $request->filled('budget')
                ? preg_replace('/[^0-9]/', '', (string) $request->input('budget'))
                : 0,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'target_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', 'in:rencana,berjalan,selesai,terlambat'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_completed' => ['nullable', 'boolean'],
        ]);

        $effectiveDeadline = $validated['deadline'] ?? $validated['target_date'] ?? null;
        $isCompleted = $request->boolean('is_completed') || (($validated['status'] ?? '') === 'selesai');
        $progress = $isCompleted ? 100 : (int) ($validated['progress'] ?? $project->progress);
        $status = $isCompleted ? 'selesai' : ($validated['status'] ?? ($progress > 0 ? 'berjalan' : 'rencana'));

        $project->update([
            'name' => $validated['name'],
            'client_name' => $validated['client_name'] ?? null,
            'budget' => $validated['budget'] ?? 0,
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'target_date' => $validated['target_date'] ?? $effectiveDeadline,
            'deadline' => $effectiveDeadline,
            'due_date' => $effectiveDeadline,
            'status' => $status,
            'progress' => $progress,
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? ($project->completed_at ?? now()) : null,
        ]);

        $this->logActivity($request, $project, 'Update Proyek', "Data proyek \"{$project->name}\" diperbarui (Progres {$project->progress}%, Status {$project->computed_status_label}).");

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function toggleComplete(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $nextCompleted = ! $project->is_completed;
        $nextProgress = $nextCompleted ? 100 : ($project->progress >= 100 ? 50 : $project->progress);
        $nextStatus = $nextCompleted ? 'selesai' : ($nextProgress > 0 ? 'berjalan' : 'rencana');

        $project->update([
            'is_completed' => $nextCompleted,
            'progress' => $nextProgress,
            'status' => $nextStatus,
            'completed_at' => $nextCompleted ? now() : null,
        ]);

        $this->logActivity(
            $request,
            $project,
            'Ubah Status Proyek',
            $nextCompleted ? "Proyek \"{$project->name}\" ditandai Selesai." : "Proyek \"{$project->name}\" dikembalikan ke status {$project->computed_status_label}."
        );

        return back()->with('success', "Status proyek \"{$project->name}\" diperbarui menjadi {$project->computed_status_label}.");
    }

    public function storeMember(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $data = $request->validate([
            'member_name' => ['required', 'string', 'max:120'],
            'role_title' => ['nullable', 'string', 'max:120'],
        ]);

        $member = $project->members()->create([
            'member_name' => $data['member_name'],
            'role_title' => $data['role_title'] ?: 'Penanggung Jawab',
        ]);

        $this->logActivity($request, $project, 'Tambah Anggota', "{$member->member_name} ({$member->role_title}) ditambahkan ke proyek.");

        return back()->with('success', 'Anggota / penanggung jawab proyek berhasil ditambahkan.');
    }

    public function storeTask(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'assignee_name' => ['nullable', 'string', 'max:120'],
            'due_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:rencana,berjalan,selesai,terlambat'],
        ]);

        $status = $data['status'] ?? 'rencana';
        $isCompleted = $status === 'selesai';

        $task = $project->tasks()->create([
            'title' => $data['title'],
            'assignee_name' => $data['assignee_name'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'status' => $status,
            'is_completed' => $isCompleted,
        ]);

        $this->syncProjectProgressFromTasks($project);
        $this->logActivity($request, $project, 'Tambah Tugas', "Tugas \"{$task->title}\" ditambahkan" . ($task->assignee_name ? " (PJ: {$task->assignee_name})." : '.'));

        return back()->with('success', 'Tugas proyek berhasil ditambahkan.');
    }

    public function toggleTask(Request $request, Project $project, Task $task): RedirectResponse
    {
        $this->authorizeOwner($request, $project);
        abort_unless((int) $task->project_id === (int) $project->id, 404);

        $nextDone = ! $task->is_completed;
        $task->update([
            'is_completed' => $nextDone,
            'status' => $nextDone ? 'selesai' : 'berjalan',
        ]);

        $this->syncProjectProgressFromTasks($project);
        $this->logActivity($request, $project, 'Status Tugas', "Tugas \"{$task->title}\" ditandai " . ($nextDone ? 'Selesai.' : 'Berjalan.'));

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function storeMilestone(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_date' => ['nullable', 'date'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $progress = (int) $data['progress'];
        $milestone = $project->milestones()->create([
            'title' => $data['title'],
            'target_date' => $data['target_date'] ?? null,
            'progress' => $progress,
            'is_completed' => $progress >= 100,
        ]);

        $this->logActivity($request, $project, 'Tambah Milestone', "Milestone \"{$milestone->title}\" ({$progress}%) ditambahkan.");

        return back()->with('success', 'Milestone proyek berhasil ditambahkan.');
    }

    public function storeAttachment(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file_url' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $attachment = $project->attachments()->create([
            'title' => $data['title'],
            'file_url' => $data['file_url'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->logActivity($request, $project, 'Lampiran Dokumen', "Lampiran \"{$attachment->title}\" ditambahkan.");

        return back()->with('success', 'Lampiran dokumen berhasil ditambahkan.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function syncProjectProgressFromTasks(Project $project): void
    {
        $tasks = $project->tasks()->get();
        if ($tasks->isEmpty()) {
            return;
        }

        $doneCount = $tasks->where('is_completed', true)->count();
        $pct = (int) round(($doneCount / $tasks->count()) * 100);
        $isCompleted = $pct >= 100;

        $project->update([
            'progress' => $pct,
            'is_completed' => $isCompleted,
            'status' => $isCompleted ? 'selesai' : ($pct > 0 ? 'berjalan' : 'rencana'),
            'completed_at' => $isCompleted ? ($project->completed_at ?? now()) : null,
        ]);
    }

    private function logActivity(Request $request, Project $project, string $action, string $description): void
    {
        ActivityLog::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'action' => $action,
            'description' => $description,
        ]);
    }

    private function authorizeOwner(Request $request, Project $project): void
    {
        abort_unless((int) $project->user_id === (int) $request->user()->id, 403);
    }
}