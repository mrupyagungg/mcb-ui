<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EmployeeTaskController extends Controller
{
    /**
     * Mengambil tugas milik Employee yang sedang login.
     */
    private function myTasks()
    {
        return Task::where('assigned_to', Auth::id());
    }

    /**
     * Daftar tugas Employee.
     */
    public function index(Request $request)
    {
        $query = $this->myTasks()
            ->with(['creator', 'latestSubmission'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->paginate(10)->withQueryString();

        $total = $this->myTasks()->count();

        $pending = $this->myTasks()
            ->where('status', 'pending')
            ->count();

        $draft = $this->myTasks()
            ->where('status', 'draft')
            ->count();

        $progress = $this->myTasks()
            ->where('status', 'in_progress')
            ->count();

        $submitted = $this->myTasks()
            ->where('status', 'submitted')
            ->count();

        $revision = $this->myTasks()
            ->where('status', 'revision')
            ->count();

        $completed = $this->myTasks()
            ->where('status', 'completed')
            ->count();

        $stats = [
            'total' => $total,
            'pending' => $pending,
            'draft' => $draft,
            'progress' => $progress,
            'submitted' => $submitted,
            'revision' => $revision,
            'completed' => $completed,
        ];

        return view('employee.tasks.index', compact(
            'tasks',
            'stats',
            'total',
            'pending',
            'draft',
            'progress',
            'submitted',
            'revision',
            'completed'
        ));
    }

    /**
     * Detail tugas.
     */
    public function show($id)
    {
        $task = $this->myTasks()
            ->with([
                'creator',
                'reviewer',
                'submissions.employee'
            ])
            ->findOrFail($id);

        return view('employee.tasks.show', compact('task'));
    }

    /**
     * Memulai tugas.
     */
    public function start($id)
    {
        $task = $this->myTasks()->findOrFail($id);

        if (!in_array($task->status, ['pending', 'revision'])) {
            return back()->with('error', 'Status tugas tidak dapat diubah.');
        }

        $task->update([
            'status' => 'in_progress',
            'started_at' => $task->started_at ?? now(),
        ]);

        return back()->with('success', 'Tugas berhasil dimulai.');
    }

    /**
     * Mengumpulkan hasil pekerjaan untuk tugas biasa.
     */
    public function submit(Request $request, $id)
    {
        $task = $this->myTasks()->findOrFail($id);

        if (!in_array($task->status, ['in_progress', 'revision', 'pending'])) {
            return back()->with('error', 'Tugas tidak dapat dikumpulkan.');
        }

        $validated = $request->validate([
            'note' => 'required|string|max:5000',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:10240',
        ], [
            'note.required' => 'Catatan hasil pekerjaan wajib diisi.',
            'evidence.max' => 'Ukuran file maksimal 10 MB.',
            'evidence.mimes' => 'Format file tidak didukung.',
        ]);

        $evidencePath = null;

        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')
                ->store('tasks/evidence/' . Auth::id(), 'public');
        }

        try {
            DB::transaction(function () use ($task, $validated, $evidencePath) {
                TaskSubmission::create([
                    'task_id' => $task->id,
                    'user_id' => Auth::id(),
                    'note' => $validated['note'],
                    'evidence_path' => $evidencePath,
                    'submitted_at' => now(),
                ]);

                $task->update([
                    'status' => 'submitted',
                    'review_note' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ]);
            });
        } catch (\Throwable $e) {
            if ($evidencePath) {
                Storage::disk('public')->delete($evidencePath);
            }

            throw $e;
        }

        return redirect()
            ->route('employee.tasks.show', $task->id)
            ->with('success', 'Hasil pekerjaan berhasil dikirim dan menunggu pemeriksaan.');
    }

    /**
     * Form tambah tugas mandiri.
     */
    public function createSelf()
    {
        return view('employee.tasks.create-self');
    }

    /**
     * Simpan tugas mandiri Employee.
     */
    public function storeSelf(Request $request)
    {
        $action = $request->input('action');

        if (!in_array($action, ['draft', 'submit'], true)) {
            return back()
                ->withInput()
                ->withErrors(['action' => 'Pilihan penyimpanan tidak valid.']);
        }

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:medium,urgent'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'note' => [$action === 'submit' ? 'required' : 'nullable', 'string'],
            'evidence' => [
                $action === 'submit' ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
                'max:10240',
            ],
        ];

        $messages = [
            'title.required' => 'Nama cluster wajib diisi.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'note.required' => 'Catatan hasil pekerjaan wajib diisi sebelum dikirim.',
            'evidence.required' => 'Bukti pekerjaan wajib diunggah sebelum dikirim.',
            'evidence.mimes' => 'Format bukti harus JPG, PNG, PDF, DOC, DOCX, XLS, atau XLSX.',
            'evidence.max' => 'Ukuran bukti maksimal 10 MB.',
            'due_date.after_or_equal' => 'Tenggat waktu tidak boleh sebelum tanggal pekerjaan.',
        ];

        $validated = $request->validate($rules, $messages);

        DB::beginTransaction();

        try {
            $userId = Auth::id();

            $task = Task::create([
                'assigned_to' => $userId,
                'created_by' => $userId,
                'source_type' => 'self',
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'priority' => $validated['priority'],
                'start_date' => $validated['start_date'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'status' => $action === 'draft' ? 'draft' : 'submitted',
                'review_stage' => $action === 'submit' ? 'coordinator' : null,
            ]);

            if ($action === 'submit') {
                $evidencePath = $request->file('evidence')
                    ->store('tasks/evidence/' . $userId, 'public');

                TaskSubmission::create([
                    'task_id' => $task->id,
                    'user_id' => $userId,
                    'note' => $validated['note'],
                    'evidence_path' => $evidencePath,
                    'submitted_at' => now(),
                ]);
            }

            DB::commit();

            if ($action === 'draft') {
                return redirect()
                    ->route('employee.tasks.index')
                    ->with('success', 'Tugas mandiri berhasil disimpan sebagai draft.');
            }

            return redirect()
                ->route('employee.tasks.index')
                ->with('success', 'Tugas mandiri berhasil dikirim kepada Coordinator.');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Tugas gagal disimpan. Silakan coba kembali.');
        }
    }

    /**
     * Form edit tugas mandiri.
     */
    public function edit($id)
    {
        $task = $this->myTasks()
            ->where('source_type', 'self')
            ->with([
                'submissions' => function ($query) {
                    $query->latest();
                }
            ])
            ->findOrFail($id);

        // Semua tugas mandiri yang belum selesai atau dibatalkan dapat diedit.
        $bolehEdit = !in_array($task->status, ['completed', 'cancelled']);

        abort_unless($bolehEdit, 403, 'Tugas ini tidak dapat diedit.');

        $latestSubmission = $task->submissions->first();

        return view('employee.tasks.edit', compact(
            'task',
            'latestSubmission'
        ));
    }

    /**
     * Update tugas mandiri.
     */
    public function update(Request $request, $id)
    {
        $task = $this->myTasks()
            ->where('source_type', 'self')
            ->with([
                'submissions' => function ($query) {
                    $query->latest();
                }
            ])
            ->findOrFail($id);

        // Semua tugas mandiri yang belum selesai atau dibatalkan dapat diedit.
        $bolehEdit = !in_array($task->status, ['completed', 'cancelled']);

        abort_unless($bolehEdit, 403, 'Tugas ini tidak dapat diedit.');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:10000',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'note' => 'required|string|max:5000',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:10240',
        ], [
            'title.required' => 'Judul pekerjaan wajib diisi.',
            'priority.required' => 'Prioritas pekerjaan wajib dipilih.',
            'note.required' => 'Catatan hasil pekerjaan wajib diisi.',
            'evidence.mimes' => 'Format bukti harus JPG, PNG, PDF, DOC, DOCX, XLS, XLSX.',
            'evidence.max' => 'Ukuran bukti maksimal 10 MB.',
        ]);

        if (
            !empty($validated['start_date']) &&
            !empty($validated['due_date']) &&
            $validated['due_date'] < $validated['start_date']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'due_date' => 'Tanggal tenggat tidak boleh sebelum tanggal mulai.',
                ]);
        }

        $latestSubmission = $task->submissions->first();

        $newEvidencePath = null;

        if ($request->hasFile('evidence')) {
            $newEvidencePath = $request->file('evidence')
                ->store('tasks/evidence/' . Auth::id(), 'public');
        }

        try {
            DB::transaction(function () use ($task, $validated, $latestSubmission, $newEvidencePath) {
                // Perbarui informasi tugas.
                $task->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'priority' => $validated['priority'],
                    'start_date' => $validated['start_date'] ?? null,
                    'due_date' => $validated['due_date'] ?? null,

                    // Setelah diedit, kirim ulang ke Coordinator.
                    'status' => 'submitted',
                    'review_stage' => 'coordinator',

                    // Bersihkan catatan pemeriksaan sebelumnya.
                    'review_note' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'coordinator_review_note' => null,
                    'coordinator_reviewed_by' => null,
                    'coordinator_reviewed_at' => null,
                    'hrd_review_note' => null,
                    'hrd_reviewed_by' => null,
                    'hrd_reviewed_at' => null,
                ]);

                // Simpan sebagai riwayat submission baru.
                TaskSubmission::create([
                    'task_id' => $task->id,
                    'user_id' => Auth::id(),
                    'note' => $validated['note'],
                    'evidence_path' => $newEvidencePath
                        ?? ($latestSubmission->evidence_path ?? null),
                    'submitted_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            if ($newEvidencePath) {
                Storage::disk('public')->delete($newEvidencePath);
            }

            throw $e;
        }

        // Bukti lama sengaja tidak dihapus agar riwayat submission sebelumnya
        // tetap bisa diakses.

        return redirect()
            ->route('employee.tasks.show', $task->id)
            ->with('success', 'Tugas berhasil diperbarui dan dikirim kembali ke Coordinator untuk diperiksa.');
    }
}