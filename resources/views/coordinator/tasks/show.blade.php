@extends('adminlte::page')

@section('title', 'Pemeriksaan Tugas Anggota')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="font-weight-bold">
            <i class="fas fa-clipboard-check mr-2"></i>
            Pemeriksaan Tugas Anggota
        </h1>

        <a href="{{ route('coordinator.tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>
@stop

@section('content')

    @php
        $statusLabels = [
            'pending' => 'Menunggu',
            'in_progress' => 'Sedang Dikerjakan',
            'submitted' => 'Sudah Dikirim',
            'revision' => 'Perlu Revisi',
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

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- INFORMASI TUGAS --}}
        <div class="col-lg-8">

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-tasks mr-1"></i>
                        Informasi Tugas
                    </h3>
                </div>

                <div class="card-body">

                    <h4 class="font-weight-bold">
                        {{ $task->title }}
                    </h4>

                    <p class="text-muted">
                        {{ $task->description ?: 'Tidak ada deskripsi tugas.' }}
                    </p>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Nama Karyawan</small>
                            <div class="font-weight-bold">
                                {{ $task->employee_name }}
                            </div>
                            <small class="text-muted">
                                ID: {{ $task->employee_id }}
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Jabatan</small>
                            <div class="font-weight-bold">
                                {{ $task->position ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Region</small>
                            <div class="font-weight-bold">
                                {{ $task->region ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Dibuat Oleh</small>
                            <div class="font-weight-bold">
                                {{ $task->creator_name ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Prioritas</small>
                            <div>
                                <span class="badge badge-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                                    {{ $priorityLabels[$task->priority] ?? ucfirst($task->priority) }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Status</small>
                            <div>
                                <span class="badge badge-{{ $statusColors[$task->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$task->status] ?? ucfirst($task->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Tanggal Mulai</small>
                            <div class="font-weight-bold">
                                {{ $task->start_date ? \Carbon\Carbon::parse($task->start_date)->format('d/m/Y') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Deadline</small>
                            <div class="font-weight-bold">
                                {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : '-' }}
                            </div>
                        </div>

                    </div>

                    @if ($task->review_note)
                        <div class="alert alert-warning mt-3">
                            <strong>Catatan pemeriksaan sebelumnya:</strong>
                            <p class="mb-0 mt-1">{{ $task->review_note }}</p>
                        </div>
                    @endif

                </div>
            </div>


            {{-- HASIL PENGIRIMAN EMPLOYEE --}}
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-file-upload mr-1"></i>
                        Hasil Pengiriman Employee
                    </h3>

                    <div class="card-tools">
                        <span class="badge badge-info">
                            {{ $submissions->count() }} Pengiriman
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    @forelse($submissions as $submission)
                        <div class="border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between flex-wrap">
                                <div>
                                    <strong>
                                        {{ $submission->employee_name ?: $task->employee_name }}
                                    </strong>
                                </div>

                                <small class="text-muted">
                                    {{ $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y H:i') : '-' }}
                                </small>
                            </div>

                            <hr>

                            <strong>Deskripsi Hasil Pekerjaan</strong>

                            <p class="mt-2">
                                {{ $submission->description ??
                                    ($submission->notes ?? ($submission->content ?? 'Tidak ada deskripsi pengiriman.')) }}
                            </p>

                            {{-- FILE BUKTI --}}
                            @php
                                $filePath =
                                    $submission->file_path ?? ($submission->file ?? ($submission->attachment ?? null));
                            @endphp

                            @if ($filePath)
                                <div class="mt-3">
                                    <strong>Bukti Pekerjaan</strong>
                                    <br>

                                    <a href="{{ asset('storage/' . ltrim($filePath, '/')) }}" target="_blank"
                                        rel="noopener" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="fas fa-external-link-alt mr-1"></i>
                                        Lihat Bukti
                                    </a>
                                </div>
                            @endif

                        </div>

                    @empty

                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p class="mb-0">
                                Employee belum mengirimkan hasil pekerjaan.
                            </p>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>


        {{-- PANEL PEMERIKSAAN --}}
        <div class="col-lg-4">

            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Keputusan Coordinator
                    </h3>
                </div>

                <div class="card-body">

                    @if ($bisaDiperiksa)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tugas ini sedang menunggu pemeriksaan Coordinator.
                        </div>

                        {{-- SETUJUI --}}
                        <form action="{{ route('coordinator.tasks.approve', $task->id) }}" method="POST"
                            onsubmit="return confirm('Setujui tugas ini dan teruskan ke HRD?')">

                            @csrf

                            <button type="submit" class="btn btn-success btn-block mb-3">
                                <i class="fas fa-check-circle mr-1"></i>
                                Setujui & Teruskan ke HRD
                            </button>
                        </form>

                        <hr>

                        {{-- MINTA REVISI --}}
                        <form action="{{ route('coordinator.tasks.revision', $task->id) }}" method="POST">

                            @csrf

                            <div class="form-group">
                                <label>Catatan Revisi</label>

                                <textarea name="review_note" class="form-control" rows="5" required maxlength="5000"
                                    placeholder="Jelaskan bagian pekerjaan yang harus diperbaiki...">{{ old('review_note') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-warning btn-block"
                                onclick="return confirm('Kembalikan tugas ini untuk direvisi?')">

                                <i class="fas fa-undo mr-1"></i>
                                Minta Revisi
                            </button>

                        </form>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-lock fa-3x text-muted mb-3"></i>

                            <h5 class="font-weight-bold">
                                Belum Dapat Diperiksa
                            </h5>

                            <p class="text-muted mb-0">
                                Tugas harus berstatus dikirim dan berada pada tahap pemeriksaan Coordinator.
                            </p>
                        </div>
                    @endif

                </div>
            </div>


            {{-- INFORMASI ALUR --}}
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        Alur Pemeriksaan
                    </h3>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <i class="fas fa-user text-primary mr-2"></i>
                        <strong>Employee</strong>
                        <br>
                        <small class="text-muted ml-4">
                            Mengerjakan dan mengirimkan hasil tugas.
                        </small>
                    </div>

                    <div class="mb-3">
                        <i class="fas fa-user-tie text-info mr-2"></i>
                        <strong>Coordinator</strong>
                        <br>
                        <small class="text-muted ml-4">
                            Memeriksa hasil, menyetujui atau meminta revisi.
                        </small>
                    </div>

                    <div>
                        <i class="fas fa-user-shield text-success mr-2"></i>
                        <strong>HRD</strong>
                        <br>
                        <small class="text-muted ml-4">
                            Melakukan pemeriksaan akhir.
                        </small>
                    </div>

                </div>
            </div>

        </div>

    </div>

@stop
