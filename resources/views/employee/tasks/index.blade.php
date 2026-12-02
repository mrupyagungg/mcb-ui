@extends('adminlte::page')

@section('title', 'My Task')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h1 class="font-weight-bold mb-2 page-title">
                <i class="fas fa-clipboard-list text-primary mr-2"></i>
                My Task
            </h1>
            <p class="text-muted mb-0 page-subtitle">
                Manage your tasks, track progress, and stay organized with ease.
            </p>
        </div>

        <div class="mt-2">
            <a href="{{ route('employee.tasks.create-self') }}" class="btn btn-success shadow-sm btn-add-task">
                <i class="fas fa-plus mr-1"></i>
                Create Task
            </a>
        </div>
    </div>
@stop

@section('content')

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <strong>
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Terjadi kesalahan:
            </strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- STATISTIK --}}
    @php
        $statItems = [
            [
                'label' => 'Total Task',
                'value' => $stats['total'] ?? 0,
                'icon' => 'fa-tasks',
                'color' => 'primary',
            ],
            [
                'label' => 'Draft',
                'value' => $stats['draft'] ?? 0,
                'icon' => 'fa-file-alt',
                'color' => 'secondary',
            ],
            [
                'label' => 'Waitting ...',
                'value' => $stats['pending'] ?? 0,
                'icon' => 'fa-clock',
                'color' => 'secondary',
            ],
            [
                'label' => 'On Progress',
                'value' => $stats['progress'] ?? 0,
                'icon' => 'fa-spinner',
                'color' => 'info',
            ],
            [
                'label' => 'Submitted',
                'value' => $stats['submitted'] ?? 0,
                'icon' => 'fa-search',
                'color' => 'warning',
            ],
            [
                'label' => 'Completed',
                'value' => $stats['completed'] ?? 0,
                'icon' => 'fa-check-circle',
                'color' => 'success',
            ],
        ];
    @endphp

    <div class="row">
        @foreach ($statItems as $item)
            <div class="col-xl col-lg-4 col-md-4 col-6">
                <div class="small-box bg-white shadow-sm border task-stat-box">
                    <div class="inner">
                        <h3 class="text-{{ $item['color'] }}">
                            {{ $item['value'] }}
                        </h3>
                        <p>{{ $item['label'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas {{ $item['icon'] }} text-{{ $item['color'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- DAFTAR TUGAS --}}
    <div class="card card-outline card-primary shadow-sm task-main-card">

        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-list mr-2 text-primary"></i>
                To-Do List
            </h3>

            <div class="card-tools">
                <span class="badge badge-primary task-count-badge">
                    {{ $tasks->total() }} Task
                </span>
            </div>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('employee.tasks.index') }}" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-4 col-sm-8">
                        <label class="filter-label">
                            <i class="fas fa-filter text-muted mr-1"></i>
                            Filter Status
                        </label>

                        <select name="status" class="form-control form-control-lg task-filter"
                            onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>
                            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>
                                Submitted
                            </option>
                            <option value="revision" {{ request('status') == 'revision' ? 'selected' : '' }}>
                                Revision
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
                        </select>
                    </div>
                    <div class="col-md-1 col-sm-4 text-right mt-2 mt-sm-0">
                        @if (request('status'))
                            <a href="{{ route('employee.tasks.index') }}" class="btn btn-primary btn-reset">
                                <i class="fas fa-times mr-1"></i>
                                Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped task-table">
                    <thead class="bg-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th class="text-left">Task Name</th>
                            <th width="15%">Assigned By</th>
                            <th width="11%">Priority</th>
                            <th width="13%">Due Date</th>
                            <th width="18%">Status</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tasks as $task)
                            @php
                                $statuses = [
                                    'draft' => ['Draft', 'secondary', 'fa-file-alt'],
                                    'pending' => ['Pending', 'secondary', 'fa-clock'],
                                    'in_progress' => ['In Progress', 'info', 'fa-spinner'],
                                    'submitted' => ['Submitted', 'warning', 'fa-search'],
                                    'revision' => ['Revision', 'danger', 'fa-exclamation-circle'],
                                    'completed' => ['Completed', 'success', 'fa-check-circle'],
                                    'cancelled' => ['Cancelled', 'dark', 'fa-ban'],
                                ];

                                $priorities = [
                                    'medium' => ['Medium', 'info'],
                                    'high' => ['High', 'warning'],
                                    'urgent' => ['Urgent', 'danger'],
                                ];

                                $status = $statuses[$task->status] ?? ['Unknown', 'secondary', 'fa-question-circle'];
                                $priority = $priorities[$task->priority] ?? ['Normal', 'secondary'];

                                $bolehEdit =
                                    (($task->source_type ?? '') === 'self' &&
                                        !in_array($task->status, ['completed', 'cancelled'])) ||
                                    (($task->source_type ?? '') !== 'self' && $task->status === 'revision');

                                $dueDate = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : null;

                                $terlambat =
                                    $dueDate &&
                                    $dueDate->lt(\Carbon\Carbon::today()) &&
                                    !in_array($task->status, ['completed', 'cancelled']);
                            @endphp

                            <tr>
                                <td class="text-center">
                                    {{ $tasks->firstItem() + $loop->index }}
                                </td>

                                <td class="task-name-cell">
                                    <div class="font-weight-bold text-dark task-name">
                                        {{ $task->title }}
                                    </div>

                                    @if ($task->description)
                                        <div class="text-muted task-description mt-1">
                                            {{ \Illuminate\Support\Str::limit($task->description, 110) }}
                                        </div>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="font-weight-bold creator-name">
                                        {{ $task->creator->name ?? '-' }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-{{ $priority[1] }} priority-badge">
                                        {{ $priority[0] }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($dueDate)
                                        <div class="{{ $terlambat ? 'text-danger font-weight-bold' : '' }} due-date">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ $dueDate->format('d/m/Y') }}
                                        </div>

                                        @if ($terlambat)
                                            <span class="badge badge-danger mt-2">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Terlambat
                                            </span>
                                        @elseif ($dueDate->isToday() && !in_array($task->status, ['completed', 'cancelled']))
                                            <span class="badge badge-warning mt-2">
                                                Hari Ini
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-{{ $status[1] }} status-badge">
                                        <i class="fas {{ $status[2] }} mr-1"></i>
                                        {{ $status[0] }}
                                    </span>

                                    @if ($task->status === 'submitted')
                                        <div class="status-description mt-2">
                                            @if (($task->review_stage ?? '') === 'coordinator')
                                                Waiting for Coordinator
                                            @elseif (($task->review_stage ?? '') === 'hrd')
                                                <i class="fas fa-user-shield mr-1"></i>
                                                Waiting for HRD
                                            @endif
                                        </div>
                                    @endif

                                    @if ($task->status === 'revision')
                                        <div class="status-description text-danger mt-2">
                                            <i class="fas fa-redo mr-1"></i>
                                            Perlu diperbaiki
                                        </div>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('employee.tasks.show', $task->id) }}"
                                            class="btn btn-sm btn-primary action-btn mr-1" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if ($bolehEdit)
                                            <button type="button" class="btn btn-sm btn-warning action-btn"
                                                data-toggle="modal" data-target="#modalEditTugas{{ $task->id }}"
                                                title="Edit Tugas">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                                    <h5 class="font-weight-bold text-muted">
                                        No Task Available
                                    </h5>
                                    <p class="text-muted mb-3">
                                        There are no tasks assigned or created yet.
                                    </p>
                                    <a href="{{ route('employee.tasks.create-self') }}" class="btn btn-primary">
                                        <i class="fas fa-plus mr-1"></i>
                                        Create Task
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                <div class="text-muted pagination-info mb-2">
                    Showing
                    <strong>{{ $tasks->firstItem() ?? 0 }}</strong>
                    from
                    <strong>{{ $tasks->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $tasks->total() }}</strong>
                    page
                </div>

                <div>
                    {{ $tasks->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>


    {{-- MODAL EDIT TUGAS --}}
    @foreach ($tasks as $task)
        @php
            $bolehEdit =
                (($task->source_type ?? '') === 'self' && !in_array($task->status, ['completed', 'cancelled'])) ||
                (($task->source_type ?? '') !== 'self' && $task->status === 'revision');

            $tugasMandiri = ($task->source_type ?? '') === 'self';
            $submissionTerakhir = $task->submissions->sortByDesc('submitted_at')->first();

            $catatanRevisi =
                $task->review_note ??
                ($task->coordinator_review_note ??
                    ($task->hrd_review_note ?? 'No revision notes available. Please check and revise your task.'));
        @endphp

        @if ($bolehEdit)
            <div class="modal fade" id="modalEditTugas{{ $task->id }}" tabindex="-1" role="dialog"
                aria-labelledby="modalEditLabel{{ $task->id }}" aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-scroll" role="document">
                    <div class="modal-content shadow">

                        <form action="{{ route('employee.tasks.update', $task->id) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            {{-- HEADER --}}
                            <div class="modal-header {{ $task->status === 'revision' ? 'bg-danger' : 'bg-warning' }}">
                                <div>
                                    <h4 class="modal-title font-weight-bold mb-1" id="modalEditLabel{{ $task->id }}">
                                        <i class="fas fa-edit mr-2"></i>
                                        {{ $task->status === 'revision' ? 'Edit Revision' : 'Edit Task' }}
                                    </h4>
                                    <small>
                                        {{ $tugasMandiri ? 'Edit your self-assigned task' : 'Revision of task based on feedback' }}
                                    </small>
                                </div>

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            {{-- BODY --}}
                            <div class="modal-body p-4">

                                {{-- INFORMASI TUGAS --}}
                                <div class="mb-4">
                                    <h5 class="font-weight-bold text-dark mb-3">
                                        <i class="fas fa-clipboard-list text-primary mr-2"></i>
                                        Information
                                    </h5>

                                    @if (!$tugasMandiri)
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Information about this task was created by Coordinator/HRD and cannot be
                                            modified by employees.
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            Task Name
                                            @if ($tugasMandiri)
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>

                                        @if ($tugasMandiri)
                                            <input type="text" name="title" class="form-control form-control-lg"
                                                value="{{ old('title', $task->title) }}" maxlength="255" required>
                                        @else
                                            <input type="text" class="form-control form-control-lg"
                                                value="{{ $task->title }}" readonly>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">Task Description</label>

                                        @if ($tugasMandiri)
                                            <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description) }}</textarea>
                                        @else
                                            <textarea class="form-control" rows="3" readonly>{{ $task->description }}</textarea>
                                        @endif
                                    </div>

                                    @if ($tugasMandiri)
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Priority <span class="text-danger">*</span>
                                            </label>

                                            <select name="priority" class="form-control form-control-lg" required>
                                                <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>
                                                    Low
                                                </option>
                                                <option value="medium"
                                                    {{ $task->priority == 'medium' ? 'selected' : '' }}>
                                                    Medium
                                                </option>
                                                <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>
                                                    High
                                                </option>
                                                <option value="urgent"
                                                    {{ $task->priority == 'urgent' ? 'selected' : '' }}>
                                                    Urgent
                                                </option>
                                            </select>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">
                                                        Start Date <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="date" name="start_date"
                                                        class="form-control form-control-lg"
                                                        value="{{ $task->start_date ? \Carbon\Carbon::parse($task->start_date)->format('Y-m-d') : '' }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">
                                                        Due Date <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="date" name="due_date"
                                                        class="form-control form-control-lg"
                                                        value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Priority</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ ucfirst($task->priority ?? '-') }}" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Due Date</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : '-' }}"
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <hr>

                                {{-- CATATAN REVISI --}}
                                @if ($task->status === 'revision')
                                    <div class="alert alert-danger mb-4">
                                        <h5 class="font-weight-bold">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            Revision Notes
                                        </h5>
                                        <div class="mt-2" style="font-size: 15px; line-height: 1.6;">
                                            {{ $catatanRevisi }}
                                        </div>
                                    </div>
                                @endif

                                {{-- HASIL PEKERJAAN --}}
                                <div class="mb-3">
                                    <h5 class="font-weight-bold text-dark mb-3">
                                        <i class="fas fa-file-alt text-primary mr-2"></i>
                                        Work Result
                                    </h5>

                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            Work Result Explanation
                                            <span class="text-danger">*</span>
                                        </label>

                                        <textarea name="note" class="form-control" rows="5" placeholder="Describe the work result..." required>{{ old('note', $submissionTerakhir->note ?? '') }}</textarea>

                                        <small class="form-text text-muted">
                                            Provide a clear explanation of the work done, including any relevant details or
                                            context.
                                        </small>
                                    </div>

                                    {{-- BUKTI LAMA --}}
                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            <i class="fas fa-paperclip text-primary mr-1"></i>
                                            Work Evidence
                                        </label>

                                        @if ($submissionTerakhir && $submissionTerakhir->evidence_path)
                                            <div class="border rounded p-3 bg-light">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-alt fa-2x text-success mr-3"></i>

                                                    <div class="flex-grow-1">
                                                        <strong class="d-block">
                                                            Work Evidence Available
                                                        </strong>
                                                        <small class="text-muted">
                                                            {{ basename($submissionTerakhir->evidence_path) }}
                                                        </small>
                                                    </div>
                                                </div>

                                                <div class="mt-3">
                                                    <a href="{{ asset('storage/' . ltrim($submissionTerakhir->evidence_path, '/')) }}"
                                                        target="_blank" rel="noopener noreferrer"
                                                        class="btn btn-outline-primary">
                                                        <i class="fas fa-eye mr-1"></i>
                                                        View Evidence
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="alert alert-secondary">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                No work evidence available.
                                            </div>
                                        @endif
                                    </div>

                                    {{-- UPLOAD BUKTI BARU --}}
                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            Ganti / Upload Bukti Baru
                                            @if (!$submissionTerakhir || !$submissionTerakhir->evidence_path)
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>

                                        <input type="file" name="evidence" class="form-control-file"
                                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                                            {{ !$submissionTerakhir || !$submissionTerakhir->evidence_path ? 'required' : '' }}>

                                        <small class="form-text text-muted">
                                            existing evidence will be replaced if a new file is uploaded.
                                            <br>
                                            Format: JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX.
                                            Maksimal 10 MB.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            {{-- FOOTER --}}
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
                                    <i class="fas fa-times mr-1"></i>
                                    cancel
                                </button>

                                <button type="submit" class="btn btn-warning btn-lg">
                                    <i class="fas fa-save mr-1"></i>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

@stop

@section('css')
    <style>
        /* Modal edit tugas */
        .modal-edit-scroll {
            max-width: 850px;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .modal-edit-scroll .modal-content {
            max-height: calc(100vh - 40px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal-edit-scroll form {
            display: flex;
            flex-direction: column;
            min-height: 0;
            flex: 1 1 auto;
        }

        .modal-edit-scroll .modal-header,
        .modal-edit-scroll .modal-footer {
            flex-shrink: 0;
        }

        .modal-edit-scroll .modal-body {
            overflow-y: auto !important;
            overflow-x: hidden;
            min-height: 0;
            flex: 1 1 auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 576px) {
            .modal-edit-scroll {
                margin: 10px;
            }

            .modal-edit-scroll .modal-content {
                max-height: calc(100vh - 20px);
            }
        }

        /* UKURAN UMUM */
        .content-wrapper {
            font-size: 15px;
        }

        .page-title {
            font-size: 28px !important;
            line-height: 1.4;
        }

        .page-subtitle {
            font-size: 15px;
        }

        /* TOMBOL */
        .btn-add-task {
            font-size: 15px;
            padding: 10px 17px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn {
            font-size: 14px;
        }

        /* STATISTIK */
        .task-stat-box {
            border-radius: 9px;
            overflow: hidden;
            transition: all .2s ease;
            min-height: 112px;
        }

        .task-stat-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, .10) !important;
        }

        .task-stat-box .inner {
            padding: 17px;
        }

        .task-stat-box h3 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .task-stat-box p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 0;
            font-weight: 500;
        }

        .task-stat-box .icon {
            top: 12px;
            right: 12px;
        }

        .task-stat-box .icon i {
            font-size: 48px;
            opacity: .15;
        }

        /* CARD */
        .task-main-card {
            border-radius: 9px;
            overflow: hidden;
        }

        .task-main-card>.card-header {
            padding: 17px 20px;
        }

        .task-main-card>.card-header .card-title {
            font-size: 17px;
        }

        .task-main-card>.card-body {
            padding: 22px;
        }

        .task-count-badge {
            font-size: 13px;
            padding: 7px 12px;
        }

        /* FILTER */
        .filter-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .task-filter {
            font-size: 15px;
            height: 43px;
            border-radius: 6px;
        }

        .btn-reset {
            font-size: 14px;
            padding: 9px 14px;
        }

        /* TABEL */
        .task-table {
            margin-bottom: 0;
        }

        .task-table th,
        .task-table td {
            vertical-align: middle !important;
            padding: 13px 12px !important;
        }

        .task-table thead th {
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
            color: #495057;
            letter-spacing: .2px;
        }

        .task-table tbody td {
            font-size: 14px;
            line-height: 1.55;
        }

        .task-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .task-name {
            font-size: 15px;
            line-height: 1.5;
        }

        .task-description {
            font-size: 13px;
            line-height: 1.6;
        }

        .creator-name {
            font-size: 14px;
        }

        .due-date {
            font-size: 13px;
            white-space: nowrap;
        }

        .task-source-badge {
            font-size: 11px;
            padding: 6px 9px;
        }

        /* BADGE */
        .badge {
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 5px;
        }

        .priority-badge {
            font-size: 12px;
            min-width: 65px;
        }

        .status-badge {
            display: inline-block;
            font-size: 12px;
            line-height: 1.5;
            white-space: normal;
            max-width: 170px;
        }

        .status-description {
            font-size: 12px;
            line-height: 1.5;
        }

        /* TOMBOL AKSI */
        .action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border-radius: 6px;
        }

        /* PAGINATION */
        .pagination-info {
            font-size: 13px;
        }

        .pagination {
            font-size: 14px;
        }

        /* MODAL */
        .modal-content {
            border-radius: 9px;
            overflow: hidden;
        }

        .modal-header {
            padding: 17px 22px;
        }

        .modal-title {
            font-size: 18px;
        }

        .modal-body {
            padding: 24px;
            font-size: 14px;
        }

        .modal-body .form-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .modal-body .form-control {
            font-size: 14px;
            min-height: 40px;
        }

        .modal-body textarea.form-control {
            min-height: auto;
        }

        .modal-body small,
        .modal-body .small {
            font-size: 12px;
            line-height: 1.6;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid #dee2e6;
        }

        /* ALERT */
        .alert {
            font-size: 14px;
            border-radius: 7px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .page-title {
                font-size: 23px !important;
            }

            .page-subtitle {
                font-size: 13px;
            }

            .task-stat-box {
                min-height: 100px;
            }

            .task-stat-box .inner {
                padding: 13px;
            }

            .task-stat-box h3 {
                font-size: 24px;
            }

            .task-stat-box p {
                font-size: 12px;
            }

            .task-stat-box .icon i {
                font-size: 35px;
            }

            .task-main-card>.card-body {
                padding: 13px;
            }

            .task-table {
                min-width: 950px;
            }

            .task-table th,
            .task-table td {
                padding: 12px 10px !important;
            }

            .modal-body {
                padding: 17px;
            }

            .modal-header {
                padding: 14px 17px;
            }

            .modal-footer {
                padding: 12px 17px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('.modal').on('shown.bs.modal', function() {
                $(this).find('input[name="title"]').trigger('focus');
            });
        });
    </script>
@stop
