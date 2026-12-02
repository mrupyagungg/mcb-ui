<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\KPIIndicator;
use App\Models\User;

class CoordinatorKPIController extends KPIController
{
    /**
     * MENGAMBIL ID TIM AKTIF MILIK COORDINATOR
     */
    private function getTeamIds()
    {
        return DB::table('teams')
            ->where('coordinator_id', Auth::id())
            ->where('is_active', 1)
            ->pluck('id');
    }

    /**
     * MENGAMBIL ID KARYAWAN AKTIF DARI SELURUH TIM
     */
    private function getEmployeeIds()
    {
        $teamIds = $this->getTeamIds();

        if ($teamIds->isEmpty()) {
            return collect();
        }

        return DB::table('team_members')
            ->whereIn('team_id', $teamIds)
            ->where('status', 'aktif')
            ->whereNull('tanggal_selesai')
            ->pluck('user_id')
            ->unique()
            ->values();
    }

    /**
     * MENGAMBIL DATA KARYAWAN BESERTA NAMA TIM
     */
    private function getEmployees()
    {
        return DB::table('team_members as tm')
            ->join('teams as t', 't.id', '=', 'tm.team_id')
            ->join('users as u', 'u.id', '=', 'tm.user_id')
            ->where('t.coordinator_id', Auth::id())
            ->where('t.is_active', 1)
            ->where('tm.status', 'aktif')
            ->whereNull('tm.tanggal_selesai')
            ->select(
                'u.id',
                'u.name',
                'u.employee_id',
                'u.position',
                DB::raw("GROUP_CONCAT(DISTINCT t.nama ORDER BY t.nama SEPARATOR ', ') as team_names")
            )
            ->groupBy(
                'u.id',
                'u.name',
                'u.employee_id',
                'u.position'
            )
            ->orderBy('u.name')
            ->get();
    }

    /**
     * DASHBOARD UTAMA COORDINATOR
     */
    public function dashboard()
    {
        $teamIds = $this->getTeamIds();
        $employeeIds = $this->getEmployeeIds();

        $totalTim = $teamIds->count();
        $totalKaryawan = $employeeIds->count();

        $totalPenilaian = DB::table('kpi_assessments')
            ->whereIn('user_id', $employeeIds)
            ->where('assessor_id', Auth::id())
            ->count();

        $menungguReview = DB::table('kpi_assessments')
            ->whereIn('user_id', $employeeIds)
            ->where('assessor_id', Auth::id())
            ->where('status', 'submitted')
            ->count();

        $totalDraft = DB::table('kpi_assessments')
            ->whereIn('user_id', $employeeIds)
            ->where('assessor_id', Auth::id())
            ->where('status', 'draft')
            ->count();

        $teams = DB::table('teams')
            ->whereIn('id', $teamIds)
            ->orderBy('nama')
            ->get();

        $membersByTeam = DB::table('team_members')
            ->join('users', 'users.id', '=', 'team_members.user_id')
            ->join('teams', 'teams.id', '=', 'team_members.team_id')
            ->whereIn('team_members.team_id', $teamIds)
            ->where('team_members.status', 'aktif')
            ->whereNull('team_members.tanggal_selesai')
            ->where('teams.is_active', 1)
            ->select(
                'team_members.team_id',
                'users.id',
                'users.name',
                'users.employee_id',
                'users.position',
                'users.region'
            )
            ->orderBy('users.name')
            ->get()
            ->groupBy('team_id');

        $teams->each(function ($team) use ($membersByTeam) {
            $team->members = $membersByTeam->get($team->id, collect());
        });

        return view('coordinator.dashboard', compact(
            'totalTim',
            'totalKaryawan',
            'totalPenilaian',
            'menungguReview',
            'totalDraft',
            'teams'
        ));
    }

    /**
     * HALAMAN PENILAIAN KPI
     */
    public function penilaian()
    {
        $employeeIds = $this->getEmployeeIds();

        $employees = User::whereIn('id', $employeeIds)
            ->orderBy('name')
            ->get();

        $periods = DB::table('kpi_periods')
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->get();

        $indikators = KPIIndicator::where('is_active', 1)
            ->where('kategori', '!=', 'admin')
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('coordinator.kpi.penilaian', compact(
            'employees',
            'periods',
            'indikators'
        ));
    }

    /**
     * MENYIMPAN PENILAIAN KPI
     */
    public function storePenilaian(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $employeeIds = $this->getEmployeeIds();

        if (!$employeeIds->contains((int) $request->user_id)) {
            abort(403, 'Karyawan tersebut bukan anggota aktif tim Anda.');
        }

        return parent::storePenilaian($request);
    }

    /**
     * REKAPITULASI PENILAIAN KPI
     */
    public function rekapitulasi(Request $request)
    {
        $employeeIds = $this->getEmployeeIds();

        $periods = DB::table('kpi_periods')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $periodId = $request->period_id
            ?? DB::table('kpi_periods')
                ->where('is_active', 1)
                ->value('id');

        $query = DB::table('kpi_assessments')
            ->join('users', 'users.id', '=', 'kpi_assessments.user_id')
            ->join('kpi_periods', 'kpi_periods.id', '=', 'kpi_assessments.period_id')
            ->whereIn('kpi_assessments.user_id', $employeeIds)
            ->where('kpi_assessments.assessor_id', Auth::id());

        if ($periodId) {
            $query->where('kpi_assessments.period_id', $periodId);
        }

        if ($request->filled('status')) {
            $query->where('kpi_assessments.status', $request->status);
        }

        $rekapitulasi = $query->select(
            'kpi_assessments.id',
            'kpi_assessments.user_id',
            'kpi_assessments.period_id',
            'kpi_assessments.kategori',
            'kpi_assessments.status',
            'kpi_assessments.nilai_akhir',
            'kpi_assessments.catatan',
            'kpi_assessments.created_at',
            'users.name',
            'users.employee_id',
            'users.position',
            'users.region',
            'kpi_periods.nama_periode'
        )
            ->orderByDesc('kpi_assessments.created_at')
            ->get();

        return view('coordinator.kpi.rekapitulasi', compact(
            'periods',
            'periodId',
            'rekapitulasi'
        ));
    }

    /**
     * QUERY DASAR TUGAS ANGGOTA TIM
     *
     * self        = tugas yang dibuat sendiri oleh Employee
     * coordinator = tugas yang dibuat oleh Coordinator
     */
    private function taskQuery()
    {
        $employeeIds = $this->getEmployeeIds();

        return DB::table('tasks')
            ->join('users as employees', 'employees.id', '=', 'tasks.assigned_to')
            ->leftJoin('users as creators', 'creators.id', '=', 'tasks.created_by')
            ->whereIn('tasks.assigned_to', $employeeIds)
            ->whereIn('tasks.source_type', ['self', 'coordinator'])
            ->select(
                'tasks.*',
                'employees.name as employee_name',
                'employees.employee_id',
                'employees.position',
                'employees.region',
                'creators.name as creator_name'
            );
    }

    /**
     * DASHBOARD TUGAS ANGGOTA
     */
    public function tugasDashboard()
    {
        $employeeIds = $this->getEmployeeIds();
        $employees = $this->getEmployees();

        $baseQuery = DB::table('tasks')
            ->whereIn('assigned_to', $employeeIds)
            ->whereIn('source_type', ['self', 'coordinator']);

        $totalTugas = (clone $baseQuery)->count();

        $menungguPemeriksaan = (clone $baseQuery)
            ->where('status', 'submitted')
            ->where('review_stage', 'coordinator')
            ->count();

        $perluRevisi = (clone $baseQuery)
            ->where('status', 'revision')
            ->count();

        $menungguHRD = (clone $baseQuery)
            ->where('review_stage', 'hrd')
            ->count();

        $selesai = (clone $baseQuery)
            ->where('status', 'completed')
            ->count();

        $tugasTerbaru = $this->taskQuery()
            ->where('tasks.status', 'submitted')
            ->where('tasks.review_stage', 'coordinator')
            ->orderByDesc('tasks.created_at')
            ->limit(10)
            ->get();

        return view('coordinator.tasks.dashboard', compact(
            'totalTugas',
            'menungguPemeriksaan',
            'perluRevisi',
            'menungguHRD',
            'selesai',
            'tugasTerbaru',
            'employees'
        ));
    }

    /**
     * MENYIMPAN TUGAS BARU DARI COORDINATOR
     */
    public function tugasStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_id' => 'required|integer|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'deadline' => 'nullable|date',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 255 karakter.',
            'user_id.required' => 'Silakan pilih karyawan.',
            'user_id.exists' => 'Karyawan tidak ditemukan.',
            'priority.required' => 'Prioritas tugas wajib dipilih.',
            'priority.in' => 'Prioritas tugas tidak valid.',
            'deadline.date' => 'Tanggal deadline tidak valid.',
        ]);

        // Pastikan karyawan merupakan anggota aktif tim Coordinator.
        $employeeIds = $this->getEmployeeIds();

        if (!$employeeIds->contains((int) $validated['user_id'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'user_id' => 'Karyawan tersebut bukan anggota aktif tim Anda.'
                ]);
        }

        DB::table('tasks')->insert([
            'assigned_to' => $validated['user_id'],
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'start_date' => null,
            'due_date' => $validated['deadline'] ?? null,
            'status' => 'pending',
            'started_at' => null,
            'completed_at' => null,
            'review_note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'source_type' => 'coordinator',
            'review_stage' => null,
            'coordinator_reviewed_by' => null,
            'coordinator_reviewed_at' => null,
            'coordinator_review_note' => null,
            'hrd_reviewed_by' => null,
            'hrd_reviewed_at' => null,
            'hrd_review_note' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('coordinator.tasks.dashboard')
            ->with('success', 'Tugas berhasil diberikan kepada karyawan.');
    }

    /**
     * DAFTAR TUGAS ANGGOTA
     */
    public function tugasIndex(Request $request)
    {
        $query = $this->taskQuery();

        if ($request->filled('status')) {
            $query->where('tasks.status', $request->status);
        }

        if ($request->filled('stage')) {
            $query->where('tasks.review_stage', $request->stage);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('tasks.title', 'like', "%{$search}%")
                    ->orWhere('employees.name', 'like', "%{$search}%")
                    ->orWhere('employees.employee_id', 'like', "%{$search}%");
            });
        }

        $tasks = $query
            ->orderByDesc('tasks.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('coordinator.tasks.index', compact('tasks'));
    }

    /**
     * DETAIL TUGAS ANGGOTA
     */
    public function tugasShow($id)
    {
        $task = $this->taskQuery()
            ->where('tasks.id', $id)
            ->first();

        abort_if(
            !$task,
            404,
            'Tugas tidak ditemukan atau bukan anggota tim Anda.'
        );

        $submissions = DB::table('task_submissions')
            ->leftJoin('users', 'users.id', '=', 'task_submissions.user_id')
            ->where('task_submissions.task_id', $task->id)
            ->select(
                'task_submissions.*',
                'users.name as employee_name'
            )
            ->orderByDesc('task_submissions.submitted_at')
            ->get();

        $bisaDiperiksa = (
            $task->status === 'submitted'
            && $task->review_stage === 'coordinator'
        );

        return view('coordinator.tasks.show', compact(
            'task',
            'submissions',
            'bisaDiperiksa'
        ));
    }

    /**
     * MENYETUJUI TUGAS DAN MENERUSKAN KE HRD
     */
    public function tugasApprove($id)
    {
        $employeeIds = $this->getEmployeeIds();

        DB::transaction(function () use ($id, $employeeIds) {
            $task = DB::table('tasks')
                ->where('id', $id)
                ->whereIn('assigned_to', $employeeIds)
                ->whereIn('source_type', ['self', 'coordinator'])
                ->lockForUpdate()
                ->first();

            abort_if(
                !$task,
                404,
                'Tugas tidak ditemukan atau bukan anggota tim Anda.'
            );

            abort_unless(
                $task->status === 'submitted'
                && $task->review_stage === 'coordinator',
                403,
                'Tugas ini tidak sedang menunggu pemeriksaan Coordinator.'
            );

            DB::table('tasks')
                ->where('id', $id)
                ->update([
                    'status' => 'submitted',
                    'review_stage' => 'hrd',
                    'coordinator_reviewed_by' => Auth::id(),
                    'coordinator_reviewed_at' => now(),
                    'coordinator_review_note' => null,
                    'review_note' => null,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('coordinator.tasks.index')
            ->with('success', 'Tugas berhasil disetujui dan diteruskan ke HRD.');
    }

    /**
     * MEMINTA REVISI TUGAS
     */
    public function tugasRevision(Request $request, $id)
    {
        $validated = $request->validate([
            'review_note' => 'required|string|max:5000',
        ], [
            'review_note.required' => 'Catatan revisi wajib diisi.',
            'review_note.max' => 'Catatan revisi maksimal 5000 karakter.',
        ]);

        $employeeIds = $this->getEmployeeIds();

        DB::transaction(function () use ($id, $employeeIds, $validated) {
            $task = DB::table('tasks')
                ->where('id', $id)
                ->whereIn('assigned_to', $employeeIds)
                ->whereIn('source_type', ['self', 'coordinator'])
                ->lockForUpdate()
                ->first();

            abort_if(
                !$task,
                404,
                'Tugas tidak ditemukan atau bukan anggota tim Anda.'
            );

            abort_unless(
                $task->status === 'submitted'
                && $task->review_stage === 'coordinator',
                403,
                'Tugas ini tidak sedang menunggu pemeriksaan Coordinator.'
            );

            DB::table('tasks')
                ->where('id', $id)
                ->update([
                    'status' => 'revision',
                    'review_stage' => 'coordinator',
                    'review_note' => $validated['review_note'],
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'coordinator_reviewed_by' => Auth::id(),
                    'coordinator_reviewed_at' => now(),
                    'coordinator_review_note' => $validated['review_note'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('coordinator.tasks.show', $id)
            ->with('success', 'Tugas dikembalikan kepada Employee untuk diperbaiki.');
    }

    /**
     * FORM TAMBAH TUGAS ANGGOTA TIM
     */
    public function tugasCreate()
    {
        $employees = $this->getEmployees();

        return view('coordinator.tasks.create', compact('employees'));
    }
}