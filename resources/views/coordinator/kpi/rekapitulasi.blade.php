@extends('adminlte::page')

@section('title', 'Rekapitulasi KPI')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">Rekapitulasi KPI</h1>
            <p class="text-muted mb-0">
                Hasil penilaian KPI anggota tim yang Anda kelola.
            </p>
        </div>
        <a href="{{ route('coordinator.kpi.penilaian') }}" class="btn btn-primary mt-2">
            Buat Penilaian
        </a>
    </div>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">Filter Rekapitulasi</h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('coordinator.kpi.rekapitulasi') }}">
                <div class="row align-items-end">
                    <div class="col-md-5 mb-2">
                        <label>Periode KPI</label>
                        <select name="period_id" class="form-control">
                            <option value="">Semua Periode</option>
                            @foreach ($periods as $period)
                                <option value="{{ $period->id }}"
                                    {{ (string) $periodId === (string) $period->id ? 'selected' : '' }}>
                                    {{ $period->nama_periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Status Penilaian</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>
                                Submitted
                            </option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan
                        </button>
                        <a href="{{ route('coordinator.kpi.rekapitulasi') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row">
        <div class="col-md-4">
            <div class="small-box bg-info shadow-sm">
                <div class="inner">
                    <h3>{{ $rekapitulasi->count() }}</h3>
                    <p>Total Penilaian</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success shadow-sm">
                <div class="inner">
                    <h3>{{ $rekapitulasi->where('status', 'approved')->count() }}</h3>
                    <p>Disetujui HRD</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-warning shadow-sm">
                <div class="inner">
                    <h3>{{ $rekapitulasi->where('status', 'submitted')->count() }}</h3>
                    <p>Menunggu Review HRD</p>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL REKAPITULASI --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                Hasil Penilaian KPI
            </h3>

            <div class="card-tools">
                <span class="badge badge-primary">
                    {{ $rekapitulasi->count() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th width="45">No.</th>
                            <th>Employee ID</th>
                            <th>Nama Karyawan</th>
                            <th>Posisi</th>
                            <th>Region</th>
                            <th>Tanggal Penilaian</th>
                            <th>Periode</th>
                            <th>Nilai Akhir</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rekapitulasi as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->employee_id ?? '-' }}</td>
                                <td class="font-weight-bold">{{ $item->name }}</td>
                                <td>{{ $item->position ?? '-' }}</td>
                                <td>{{ $item->region ?? '-' }}</td>
                                <td class="text-center">
                                    {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}
                                </td>
                                <td>{{ $item->nama_periode ?? '-' }}</td>
                                <td class="text-center font-weight-bold">
                                    {{ $item->nilai_akhir !== null ? number_format($item->nilai_akhir, 2) : '-' }}
                                </td>
                                <td class="text-center">
                                    @if ($item->status === 'submitted')
                                        <span class="badge badge-warning">Menunggu Review</span>
                                    @elseif ($item->status === 'approved')
                                        <span class="badge badge-success">Approved</span>
                                    @elseif ($item->status === 'draft')
                                        <span class="badge badge-secondary">Draft</span>
                                    @else
                                        <span class="badge badge-light">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data penilaian KPI.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        .card,
        .small-box {
            border-radius: 8px;
        }

        .table th,
        .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .small-box .inner h3 {
            font-size: 28px;
        }
    </style>
@stop
