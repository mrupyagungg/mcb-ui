@extends('adminlte::page')

@section('title', 'Dashboard Tugas Anggota')
@section('plugins.Select2', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="font-weight-bold">
            <i class="fas fa-clipboard-check text-primary mr-2"></i>
            Dashboard Tugas Anggota
        </h1>
        <button type="button" class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambahTugas">
            <i class="fas fa-plus mr-1"></i> Tambah Tugas
        </button>
    </div>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row">
        <div class="col-lg col-md-4 col-6">
            <div class="small-box bg-white shadow-sm border">
                <div class="inner">
                    <h3 class="text-primary">{{ $totalTugas ?? 0 }}</h3>
                    <p>Total Tugas</p>
                </div>
                <div class="icon"><i class="fas fa-tasks text-primary" style="opacity:.15"></i></div>
            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="small-box bg-white shadow-sm border">
                <div class="inner">
                    <h3 class="text-warning">{{ $menungguPemeriksaan ?? 0 }}</h3>
                    <p>Menunggu Pemeriksaan</p>
                </div>
                <div class="icon"><i class="fas fa-clock text-warning" style="opacity:.15"></i></div>
            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="small-box bg-white shadow-sm border">
                <div class="inner">
                    <h3 class="text-danger">{{ $perluRevisi ?? 0 }}</h3>
                    <p>Perlu Revisi</p>
                </div>
                <div class="icon"><i class="fas fa-edit text-danger" style="opacity:.15"></i></div>
            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="small-box bg-white shadow-sm border">
                <div class="inner">
                    <h3 class="text-info">{{ $menungguHRD ?? 0 }}</h3>
                    <p>Menunggu HRD</p>
                </div>
                <div class="icon"><i class="fas fa-user-shield text-info" style="opacity:.15"></i></div>
            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="small-box bg-white shadow-sm border">
                <div class="inner">
                    <h3 class="text-success">{{ $selesai ?? 0 }}</h3>
                    <p>Selesai</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle text-success" style="opacity:.15"></i></div>
            </div>
        </div>
    </div>

    {{-- TABEL TUGAS --}}
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-clock text-warning mr-1"></i>
                Tugas Menunggu Pemeriksaan
            </h3>
            <div class="card-tools">
                <a href="{{ route('coordinator.tasks.index') }}" class="btn btn-sm btn-primary">
                    Lihat Semua Tugas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr class="text-center">
                        <th width="5%">No</th>
                        <th>Nama Tugas</th>
                        <th>Karyawan</th>
                        <th>Prioritas</th>
                        <th>Tanggal Pengiriman</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugasTerbaru ?? [] as $task)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ data_get($task, 'title', '-') }}</strong>
                                <div class="small text-muted">
                                    {{ \Illuminate\Support\Str::limit((string) data_get($task, 'description', '-'), 70) }}
                                </div>
                            </td>
                            <td class="text-center">
                                {{ $task->employee_name ?? '-' }}
                                <div class="small text-muted">{{ $task->employee_id ?? '-' }}</div>
                                <div class="small text-muted">{{ $task->position ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                @php
                                    $priority = strtolower($task->priority ?? 'medium');
                                    $priorityColor = 'secondary';
                                    $priorityLabel = ucfirst($priority);

                                    if ($priority == 'low') {
                                        $priorityColor = 'success';
                                        $priorityLabel = 'Rendah';
                                    } elseif ($priority == 'medium') {
                                        $priorityColor = 'info';
                                        $priorityLabel = 'Normal';
                                    } elseif ($priority == 'high') {
                                        $priorityColor = 'warning';
                                        $priorityLabel = 'Tinggi';
                                    } elseif ($priority == 'urgent') {
                                        $priorityColor = 'danger';
                                        $priorityLabel = 'Mendesak';
                                    }
                                @endphp
                                <span class="badge badge-{{ $priorityColor }}">
                                    {{ $priorityLabel }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ $task->created_at ? \Carbon\Carbon::parse($task->created_at)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('coordinator.tasks.show', $task->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada tugas yang menunggu pemeriksaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH TUGAS --}}
    <div class="modal fade" id="modalTambahTugas" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('coordinator.tasks.store') }}" method="POST" id="formTambahTugas">
                @csrf

                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title font-weight-bold text-white">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Tambah Tugas Anggota
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label for="title">Nama Tugas <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                placeholder="Contoh: Pembuatan laporan mingguan" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi Tugas</label>
                            <textarea name="description" id="description" rows="3"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan detail pekerjaan">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="user_id">Pilih Anggota Tim <span class="text-danger">*</span></label>
                            <select name="user_id" id="user_id"
                                class="form-control select2-anggota-tugas @error('user_id') is-invalid @enderror" required
                                style="width:100%;">
                                <option value=""></option>

                                @forelse($employees ?? [] as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ (string) old('user_id') === (string) $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                        ({{ $employee->employee_id ?? '-' }})
                                        - {{ $employee->position ?? '-' }}
                                        - Tim {{ $employee->team_names ?? '-' }}
                                    </option>
                                @empty
                                    <option value="" disabled>Belum ada anggota tim aktif</option>
                                @endforelse
                            </select>

                            @error('user_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <small class="form-text text-muted">
                                Hanya anggota aktif dari tim yang berada di bawah koordinasi Anda.
                            </small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="priority">Prioritas <span class="text-danger">*</span></label>
                                    <select name="priority" id="priority" class="form-control" required>
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Rendah
                                        </option>
                                        <option value="medium"
                                            {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Normal</option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi
                                        </option>
                                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                            Mendesak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="deadline">Deadline</label>
                                    <input type="date" name="deadline" id="deadline"
                                        class="form-control @error('deadline') is-invalid @enderror"
                                        min="{{ date('Y-m-d') }}" value="{{ old('deadline') }}">
                                    @error('deadline')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan Tambahan</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control"
                                placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tugas akan diberikan kepada anggota yang dipilih dan mengikuti alur pemeriksaan
                            <strong>Coordinator kemudian HRD</strong>.
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanTugas">
                            <i class="fas fa-save mr-1"></i> Simpan Tugas
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@stop

@section('css')
    <style>
        .small-box {
            border-radius: 8px;
        }

        .table td {
            vertical-align: middle;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container--bootstrap4 .select2-selection {
            min-height: 38px;
        }

        .select2-dropdown {
            z-index: 1060;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            var modal = $('#modalTambahTugas');
            var selectAnggota = $('#user_id');

            selectAnggota.select2({
                theme: 'bootstrap4',
                width: '100%',
                placeholder: '-- Cari nama, Employee ID, atau tim --',
                allowClear: true,
                dropdownParent: modal,
                language: {
                    noResults: function() {
                        return 'Karyawan tidak ditemukan';
                    },
                    searching: function() {
                        return 'Sedang mencari...';
                    }
                }
            });

            @if ($errors->any())
                modal.modal('show');
            @endif

            $('#formTambahTugas').on('submit', function() {
                $('#btnSimpanTugas')
                    .prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            });
        });
    </script>
@stop
