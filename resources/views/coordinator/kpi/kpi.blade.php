@extends('adminlte::page')

@section('title', 'Coordinator KPI Dashboard')

@section('content_header')
    <h1 class="font-weight-bold">
        <i class="fas fa-chart-line text-primary mr-2"></i>
        Coordinator KPI Dashboard
    </h1>
    <p class="text-muted">Monitoring penilaian KPI anggota tim.</p>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalTim }}</h3>
                    <p>Total Tim Aktif</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $totalKaryawan }}</h3>
                    <p>Anggota Aktif</p>
                </div>
                <div class="icon"><i class="fas fa-user-friends"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $menungguReview }}</h3>
                    <p>Menunggu Review HRD</p>
                </div>
                <div class="icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $totalDraft }}</h3>
                    <p>Penilaian Draft</p>
                </div>
                <div class="icon"><i class="fas fa-file-alt"></i></div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-users mr-2"></i> Tim Saya
            </h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Tim</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-weight-bold">{{ $team->nama }}</td>
                            <td>{{ $team->deskripsi ?? '-' }}</td>
                            <td><span class="badge badge-success">Aktif</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada tim yang ditugaskan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <a href="{{ route('coordinator.kpi.penilaian') }}" class="btn btn-primary btn-block">
                <i class="fas fa-edit mr-1"></i> Input Penilaian KPI
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('coordinator.kpi.rekapitulasi') }}" class="btn btn-outline-primary btn-block">
                <i class="fas fa-chart-bar mr-1"></i> Lihat Rekapitulasi
            </a>
        </div>
    </div>
@stop
