@extends('adminlte::page')

@section('title', 'Detail Tugas')

@section('content_header')
    <h1 class="font-weight-bold">
        <i class="fas fa-clipboard-check text-primary mr-2"></i>
        Detail Tugas
    </h1>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statuses = [
            'pending' => ['Belum Dikerjakan', 'secondary'],
            'in_progress' => ['Sedang Dikerjakan', 'info'],
            'submitted' => ['Menunggu Review', 'warning'],
            'revision' => ['Perlu Revisi', 'danger'],
            'completed' => ['Selesai', 'success'],
            'cancelled' => ['Dibatalkan', 'dark'],
        ];

        $priorities = [
            'low' => ['Rendah', 'secondary'],
            'medium' => ['Normal', 'info'],
            'high' => ['Tinggi', 'warning'],
            'urgent' => ['High Priority', 'danger'],
        ];

        $status = $statuses[$task->status] ?? ['Tidak diketahui', 'secondary'];
        $priority = $priorities[$task->priority] ?? ['Normal', 'secondary'];
    @endphp

    <div class="row">

        <div class="col-lg-8">

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        Informasi Pekerjaan
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-{{ $status[1] }}">
                            {{ $status[0] }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <h4 class="font-weight-bold">{{ $task->title }}</h4>

                    <hr>

                    <h6 class="font-weight-bold">Deskripsi Tugas</h6>
                    <div style="white-space: pre-line;">
                        {{ $task->description ?: 'Tidak ada deskripsi.' }}
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Pemberi Tugas</small>
                            <div class="font-weight-bold">
                                {{ $task->creator->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Prioritas</small>
                            <div>
                                <span class="badge badge-{{ $priority[1] }}">
                                    {{ $priority[0] }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Tanggal Mulai</small>
                            <div class="font-weight-bold">
                                {{ $task->start_date?->format('d F Y') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Deadline</small>
                            <div class="font-weight-bold text-danger">
                                {{ $task->due_date?->format('d F Y') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if ($task->review_note)
                        <div class="alert alert-warning mt-3">
                            <strong>
                                <i class="fas fa-comment-alt mr-1"></i>
                                Catatan pemeriksa
                            </strong>
                            <p class="mb-0 mt-2">{{ $task->review_note }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pengumpulan --}}
            <div class="card card-outline card-info shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        Riwayat Pengumpulan
                    </h3>
                </div>

                <div class="card-body">
                    @forelse($task->submissions as $submission)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>
                                    Pengumpulan #{{ $loop->iteration }}
                                </strong>
                                <small class="text-muted">
                                    {{ $submission->submitted_at?->format('d/m/Y H:i') }}
                                </small>
                            </div>

                            <p class="mt-2 mb-2">
                                {{ $submission->note }}
                            </p>

                            @if ($submission->evidence_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($submission->evidence_path) }}"
                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-paperclip mr-1"></i>
                                    Lihat Bukti Pekerjaan
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada hasil pekerjaan yang dikumpulkan.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>

        <div class="col-lg-4">

            {{-- Aksi --}}
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        Aksi Pekerjaan
                    </h3>
                </div>

                <div class="card-body">

                    @if (in_array($task->status, ['pending', 'revision']))
                        <form method="POST" action="{{ route('employee.tasks.start', $task->id) }}">
                            @csrf
                            <button class="btn btn-primary btn-block mb-3">
                                <i class="fas fa-play mr-1"></i>
                                {{ $task->status === 'revision' ? 'Mulai Revisi' : 'Mulai Kerjakan' }}
                            </button>
                        </form>
                    @endif

                    @if (in_array($task->status, ['pending', 'in_progress', 'revision']))
                        <hr>

                        <h6 class="font-weight-bold mb-3">
                            Kirim Hasil Pekerjaan
                        </h6>

                        <form method="POST" action="{{ route('employee.tasks.submit', $task->id) }}"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="form-group">
                                <label>Catatan Hasil Pekerjaan</label>
                                <textarea name="note" class="form-control" rows="5" required
                                    placeholder="Jelaskan hasil pekerjaan yang telah diselesaikan...">{{ old('note') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Bukti Pekerjaan</label>
                                <div class="custom-file">
                                    <input type="file" name="evidence" class="custom-file-input" id="evidence"
                                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
                                    <label class="custom-file-label" for="evidence">
                                        Pilih file
                                    </label>
                                </div>
                                <small class="text-muted">
                                    JPG, PNG, PDF, Word atau Excel. Maksimal 10 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success btn-block"
                                onclick="return confirm('Kirim hasil pekerjaan sekarang?')">
                                <i class="fas fa-paper-plane mr-1"></i>
                                Kirim Hasil
                            </button>
                        </form>
                    @elseif($task->status === 'submitted')
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            Hasil pekerjaan sedang menunggu pemeriksaan.
                        </div>
                    @elseif($task->status === 'completed')
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle mr-1"></i>
                            Tugas telah disetujui dan diselesaikan.
                        </div>
                    @else
                        <div class="alert alert-secondary mb-0">
                            Tugas ini sudah tidak aktif.
                        </div>
                    @endif

                </div>
            </div>

            <a href="{{ route('employee.tasks.index') }}" class="btn btn-default btn-block">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali ke Daftar Tugas
            </a>

        </div>

    </div>

@stop

@section('js')
    <script>
        $(document).on('change', '.custom-file-input', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').html(fileName || 'Pilih file');
        });
    </script>
@stop
