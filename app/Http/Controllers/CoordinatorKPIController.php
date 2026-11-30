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
     * Mengambil ID tim aktif milik Coordinator yang login.
     */
    private function getTeamIds()
    {
        return DB::table('teams')
            ->where('coordinator_id', Auth::id())
            ->where('is_active', 1)
            ->pluck('id');
    }

    /**
     * Mengambil ID karyawan aktif dari seluruh tim Coordinator.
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
            ->pluck('user_id')
            ->unique()
            ->values();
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

        // Ambil seluruh anggota dari tim Coordinator
        $membersByTeam = DB::table('team_members')
            ->join('users', 'users.id', '=', 'team_members.user_id')
            ->whereIn('team_members.team_id', $teamIds)
            ->where('team_members.status', 'aktif')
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

        // Masukkan anggota ke masing-masing tim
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
            abort(403, 'Karyawan tersebut bukan anggota tim Anda.');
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
}