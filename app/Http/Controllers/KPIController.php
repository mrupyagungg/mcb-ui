<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Models\KPIIndicator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class KPIController extends Controller
{
    /**
     * KATEGORI KPI MCB
     */
    private const KATEGORI = [
        'dokumen',
        'drafter',
        'permit',
        'waspang',
        'logistic',
        'admin',
    ];

    /**
     * DASHBOARD KPI
     */
    public function dashboard()
    {
        return view('hrd.kpi.dashboard');
    }

    /**
     * HALAMAN INDIKATOR KPI
     */
    public function indikator()
    {
        $indikators = KPIIndicator::orderBy('kategori')
            ->orderBy('nama')
            ->get();

        $totalBobot = KPIIndicator::selectRaw('kategori, SUM(bobot) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('hrd.kpi.indikator', compact(
            'indikators',
            'totalBobot'
        ));
    }

    /**
     * SIMPAN INDIKATOR KPI
     */
    public function storeIndikator(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',

            'kategori' => [
                'required',
                Rule::in(self::KATEGORI),
            ],

            'jenis' => [
                'required',
                Rule::in(['target', 'rubrik']),
            ],

            'bobot' => 'required|numeric|min:0.01|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($request, $data) {

            $total = KPIIndicator::where('kategori', $data['kategori'])
                ->lockForUpdate()
                ->sum('bobot');

            $sisa = 100 - (float) $total;

            if ((float) $data['bobot'] > $sisa + 0.000001) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'bobot' => 'Total bobot kategori '
                            . strtoupper($data['kategori'])
                            . ' tidak boleh melebihi 100%. Sisa bobot: '
                            . number_format(max(0, $sisa), 2)
                            . '%.'
                    ]);
            }

            $data['is_active'] = $request->boolean('is_active');

            KPIIndicator::create($data);

            return redirect()
                ->route('hrd.kpi.indikator')
                ->with('success', 'Indikator KPI berhasil ditambahkan.');
        });
    }

    /**
     * UPDATE INDIKATOR KPI
     */
    public function updateIndikator(Request $request, $id)
    {
        $indikator = KPIIndicator::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:150',

            'kategori' => [
                'required',
                Rule::in(self::KATEGORI),
            ],

            'jenis' => [
                'required',
                Rule::in(['target', 'rubrik']),
            ],

            'bobot' => 'required|numeric|min:0.01|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($request, $data, $indikator, $id) {

            $totalLain = KPIIndicator::where('kategori', $data['kategori'])
                ->where('id', '!=', $id)
                ->lockForUpdate()
                ->sum('bobot');

            $sisa = 100 - (float) $totalLain;

            if ((float) $data['bobot'] > $sisa + 0.000001) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'bobot' => 'Total bobot kategori '
                            . strtoupper($data['kategori'])
                            . ' tidak boleh melebihi 100%. Sisa bobot: '
                            . number_format(max(0, $sisa), 2)
                            . '%.'
                    ]);
            }

            $data['is_active'] = $request->boolean('is_active');

            $indikator->update($data);

            return redirect()
                ->route('hrd.kpi.indikator')
                ->with('success', 'Indikator KPI berhasil diperbarui.');
        });
    }

    /**
     * HALAMAN PENILAIAN KPI
     */
    public function penilaian()
    {
        $employees = User::orderBy('name')->get();

        $periods = DB::table('kpi_periods')
            ->select(
                'id',
                'nama_periode',
                'tanggal_mulai',
                'tanggal_selesai',
                'is_active'
            )
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->get();

        $indikators = KPIIndicator::where('is_active', true)
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('hrd.kpi.penilaian', compact(
            'employees',
            'periods',
            'indikators'
        ));
    }

    /**
     * HAPUS INDIKATOR KPI
     */
    public function destroyIndikator($id)
    {
        $indikator = KPIIndicator::findOrFail($id);

        // Jangan hapus indikator jika sudah digunakan
        // dalam detail penilaian KPI.
        if (
            Schema::hasTable('kpi_assessment_details') &&
            DB::table('kpi_assessment_details')
                ->where('indicator_id', $id)
                ->exists()
        ) {
            return redirect()
                ->route('hrd.kpi.indikator')
                ->withErrors([
                    'indikator' => 'Indikator sudah digunakan dalam penilaian KPI. '
                        . 'Silakan nonaktifkan indikator, bukan menghapusnya.'
                ]);
        }

        $indikator->delete();

        return redirect()
            ->route('hrd.kpi.indikator')
            ->with('success', 'Indikator KPI berhasil dihapus.');
    }


    /**
     * SIMPAN PENILAIAN KPI
     */
    public function storePenilaian(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'period_id' => 'required|exists:kpi_periods,id',
            'kategori' => [
                'required',
                Rule::in(self::KATEGORI),
            ],
            'status' => 'required|in:draft,submitted',
            'catatan' => 'nullable|string|max:5000',
            'details' => 'required|array|min:1',
            'details.*.target' => 'nullable|numeric|min:0',
            'details.*.realisasi' => 'nullable|numeric|min:0',
            'details.*.nilai_rubrik' => 'nullable|numeric|min:0|max:100',
            'details.*.bukti' => 'nullable|string|max:5000',
            'details.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Pastikan periode masih aktif
        $period = DB::table('kpi_periods')
            ->where('id', $data['period_id'])
            ->where('is_active', 1)
            ->first();

        if (!$period) {
            return back()
                ->withInput()
                ->with('error', 'Periode KPI tidak aktif.');
        }

        // Ambil indikator sesuai kategori
        $indicatorIds = array_keys($data['details']);

        $indikators = KPIIndicator::whereIn('id', $indicatorIds)
            ->where('kategori', $data['kategori'])
            ->where('is_active', 1)
            ->get()
            ->keyBy('id');

        if ($indikators->count() !== count($indicatorIds)) {
            return back()
                ->withInput()
                ->with('error', 'Indikator KPI tidak valid atau tidak sesuai kategori.');
        }

        return DB::transaction(function () use ($request, $data, $indikators) {

            $totalBobot = 0;
            $totalNilai = 0;
            $detailsToSave = [];

            foreach ($data['details'] as $indicatorId => $detail) {

                $indikator = $indikators->get($indicatorId);

                if (!$indikator) {
                    continue;
                }

                $nilai = null;
                $target = $detail['target'] ?? null;
                $realisasi = $detail['realisasi'] ?? null;
                $nilaiRubrik = $detail['nilai_rubrik'] ?? null;

                if ($indikator->jenis === 'target') {

                    if ($data['status'] === 'submitted') {
                        if ($target === null || $realisasi === null || (float) $target <= 0) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                "details.$indicatorId.target" => 'Target dan realisasi wajib diisi. Target harus lebih dari 0.',
                            ]);
                        }
                    }

                    if ($target !== null && (float) $target > 0 && $realisasi !== null) {
                        $nilai = min(100, ((float) $realisasi / (float) $target) * 100);
                    }

                } elseif ($indikator->jenis === 'rubrik') {

                    if ($data['status'] === 'submitted' && $nilaiRubrik === null) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            "details.$indicatorId.nilai_rubrik" => 'Nilai rubrik wajib diisi.',
                        ]);
                    }

                    if ($nilaiRubrik !== null) {
                        $nilai = (float) $nilaiRubrik;
                    }
                }

                $bukti = $detail['bukti'] ?? null;
                $fileBukti = null;

                if ($request->hasFile("details.$indicatorId.file")) {
                    $fileBukti = $request
                        ->file("details.$indicatorId.file")
                        ->store('kpi/bukti', 'public');
                }

                if ($data['status'] === 'submitted' && empty($bukti) && empty($fileBukti)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "details.$indicatorId.bukti" => 'Bukti penilaian wajib diisi atau diunggah.',
                    ]);
                }

                $detailsToSave[] = [
                    'kpi_indicator_id' => $indikator->id,
                    'target' => $target,
                    'realisasi' => $realisasi,
                    'nilai_rubrik' => $nilai,
                    'bukti' => $bukti,
                    'file_bukti' => $fileBukti,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if ($nilai !== null) {
                    $bobot = (float) $indikator->bobot;
                    $totalNilai += $nilai * $bobot;
                    $totalBobot += $bobot;
                }
            }

            if (empty($detailsToSave)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'details' => 'Belum ada detail indikator yang dapat disimpan.',
                ]);
            }

            $nilaiAkhir = $totalBobot > 0
                ? round($totalNilai / $totalBobot, 2)
                : null;

            $assessmentId = DB::table('kpi_assessments')->insertGetId([
                'user_id' => $data['user_id'],
                'period_id' => $data['period_id'],
                'assessor_id' => Auth::id(),
                'kategori' => $data['kategori'],
                'status' => $data['status'],
                'catatan' => $data['catatan'] ?? null,
                'nilai_akhir' => $nilaiAkhir,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($detailsToSave as &$detailRow) {
                $detailRow['kpi_assessment_id'] = $assessmentId;
            }
            unset($detailRow);

            DB::table('kpi_assessment_details')->insert($detailsToSave);

            if ($request->routeIs('coordinator.kpi.penilaian.store')) {
                return redirect()
                    ->route('coordinator.kpi.penilaian')
                    ->with('success', 'Penilaian KPI berhasil disimpan.');
            }

            return redirect()
                ->route('hrd.kpi.penilaian')
                ->with('success', 'Penilaian KPI berhasil disimpan.');
        });
    }

    /**
     * REKAPITULASI KPI
     */
    public function rekapitulasi(Request $request)
    {
        $periods = DB::table('kpi_periods')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $periodId = $request->period_id
            ?? DB::table('kpi_periods')
                ->where('is_active', 1)
                ->value('id');

        $rekapitulasi = DB::table('kpi_assessments')
            ->join('users', 'users.id', '=', 'kpi_assessments.user_id')
            ->join('kpi_periods', 'kpi_periods.id', '=', 'kpi_assessments.period_id')
            ->select(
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
            ->when($periodId, function ($query) use ($periodId) {
                $query->where('kpi_assessments.period_id', $periodId);
            })
            ->orderBy('users.name')
            ->get();

        return view('hrd.kpi.rekapitulasi', compact(
            'periods',
            'periodId',
            'rekapitulasi'
        ));
    }

}