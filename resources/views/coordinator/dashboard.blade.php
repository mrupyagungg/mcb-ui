@extends('adminlte::page')

@section('title', 'Dashboard Coordinator')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">Dashboard Coordinator</h1>
            <p class="text-muted mb-0">
                Selamat datang, {{ Auth::user()->name }}. Kelola tim dan penilaian KPI Anda.
            </p>
        </div>
        <div class="mt-2">
            <span class="badge badge-primary p-2">Coordinator</span>
        </div>
    </div>
@stop

@section('content')

    {{-- RINGKASAN --}}
    <div class="row">
        <div class="col-lg-4 col-md-6">
            <div class="small-box bg-info shadow-sm">
                <div class="inner">
                    <h3>{{ $totalTim ?? 0 }}</h3>
                    <p>Total Tim</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#daftar-tim" class="small-box-footer">
                    Lihat Tim <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="small-box bg-success shadow-sm">
                <div class="inner">
                    <h3>{{ $totalKaryawan ?? 0 }}</h3>
                    <p>Total Anggota Tim</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-friends"></i>
                </div>
                <a href="#daftar-tim" class="small-box-footer">
                    Lihat Anggota <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="small-box bg-primary shadow-sm">
                <div class="inner">
                    <h3>{{ $totalPenilaian ?? 0 }}</h3>
                    <p>Total Penilaian KPI</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <a href="{{ route('coordinator.kpi.rekapitulasi') }}" class="small-box-footer">
                    Lihat Rekapitulasi <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- STATUS PENILAIAN --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Menunggu Review HRD</span>
                    <span class="info-box-number">{{ $menungguReview ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-secondary">
                    <i class="fas fa-file-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Penilaian Draft</span>
                    <span class="info-box-number">{{ $totalDraft ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- MENU KPI --}}
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                Menu Pengelolaan KPI
            </h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <a href="{{ route('coordinator.kpi.penilaian') }}" class="btn btn-primary btn-block py-3">
                        Buat Penilaian KPI
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('coordinator.kpi.rekapitulasi') }}" class="btn btn-outline-primary btn-block py-3">
                        Lihat Rekapitulasi KPI
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR TIM --}}
    <div class="card card-outline card-primary shadow-sm" id="daftar-tim">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                Tim yang Saya Kelola
            </h3>

            <div class="card-tools">
                <span class="badge badge-primary">
                    {{ $teams->count() }} Tim
                </span>
            </div>
        </div>

        <div class="card-body">
            @forelse($teams as $team)
                <div class="card card-outline card-info mb-3">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            {{ $team->nama }}
                        </h3>

                        <div class="card-tools">
                            <span class="badge badge-success">
                                {{ $team->members->count() }} Anggota
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <p class="text-muted mb-3">
                            {{ $team->deskripsi ?? 'Tidak ada deskripsi tim.' }}
                        </p>

                        <h6 class="font-weight-bold mb-3">Daftar Anggota</h6>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">No.</th>
                                        <th>Nama Karyawan</th>
                                        <th>Employee ID</th>
                                        <th>Posisi</th>
                                        <th>Region</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($team->members as $memberIndex => $member)
                                        <tr>
                                            <td>{{ $memberIndex + 1 }}</td>
                                            <td>
                                                <strong>{{ $member->name }}</strong>
                                            </td>
                                            <td>{{ $member->employee_id ?? '-' }}</td>
                                            <td>{{ $member->position ?? '-' }}</td>
                                            <td>{{ $member->region ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                Belum ada anggota aktif dalam tim ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    Belum ada tim yang ditugaskan kepada Anda.
                </div>
            @endforelse
        </div>
    </div>

@stop

@section('css')
    <style>
        .small-box,
        .info-box,
        .card {
            border-radius: 8px;
        }

        .small-box .icon i {
            font-size: 65px;
            top: 15px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .small-box-footer {
            font-size: 13px;
        }
    </style>
@stop
