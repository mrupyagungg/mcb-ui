@extends('adminlte::page')

@section('title', 'Daftar Tugas Anggota')

@section('content_header')
    <h1 class="font-weight-bold">
        <i class="fas fa-tasks mr-2"></i>Daftar Tugas Anggota
    </h1>
@stop

@section('content')

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Semua Tugas Anggota Tim</h3>
            <div class="card-tools">
                <a href="{{ route('coordinator.tasks.dashboard') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('coordinator.tasks.index') }}" class="mb-3">

                <div class="row">
                    <div class="col-md-5 mb-2">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari judul atau nama karyawan..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 mb-2">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            @foreach ([
            'pending' => 'Menunggu',
            'in_progress' => 'Dikerjakan',
            'submitted' => 'Dikirim',
            'revision' => 'Revisi',
            'completed' => 'Selesai',
        ] as $key => $label)
                                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <select name="stage" class="form-control">
                            <option value="">Semua Tahapan</option>
                            <option value="coordinator" {{ request('stage') == 'coordinator' ? 'selected' : '' }}>
                                Coordinator
                            </option>
                            <option value="hrd" {{ request('stage') == 'hrd' ? 'selected' : '' }}>
                                HRD
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th width="45">No</th>
                            <th>Judul Tugas</th>
                            <th>Karyawan</th>
                            <th>Prioritas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Tahapan</th>
                            <th width="90">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tasks as $task)
                            @php
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'in_progress' => 'Dikerjakan',
                                    'submitted' => 'Dikirim',
                                    'revision' => 'Revisi',
                                    'completed' => 'Selesai',
                                ];

                                $statusColors = [
                                    'pending' => 'secondary',
                                    'in_progress' => 'info',
                                    'submitted' => 'primary',
                                    'revision' => 'warning',
                                    'completed' => 'success',
                                ];

                                $priorityLabels = [
                                    'low' => 'Rendah',
                                    'medium' => 'Normal',
                                    'high' => 'Tinggi',
                                    'urgent' => 'Mendesak',
                                ];

                                $priorityColors = [
                                    'low' => 'success',
                                    'medium' => 'info',
                                    'high' => 'warning',
                                    'urgent' => 'danger',
                                ];
                            @endphp

                            <tr>
                                <td>{{ $tasks->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $task->title }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ Str::limit($task->description, 70) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $task->employee_name }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $task->employee_id }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge badge-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                                        {{ $priorityLabels[$task->priority] ?? ucfirst($task->priority) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : '-' }}
                                </td>

                                <td>
                                    <span class="badge badge-{{ $statusColors[$task->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$task->status] ?? ucfirst($task->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $task->review_stage ? strtoupper($task->review_stage) : '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('coordinator.tasks.show', $task->id) }}" class="btn btn-sm btn-info"
                                        title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <br>
                                    Belum ada tugas anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>

@stop
