@extends('adminlte::page')

@section('title', 'Penilaian KPI')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">
                <i class="fas fa-clipboard-check text-primary mr-2"></i>
                Penilaian KPI
            </h1>
            <p class="text-muted mb-0">
                Evaluasi kinerja dan pencapaian karyawan PT Megantara Cipta Bersaudara
            </p>
        </div>
    </div>
@stop

@section('content')
    <div class="container-fluid">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Terdapat kesalahan input:
                </strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('coordinator.kpi.penilaian.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- INFORMASI PENILAIAN --}}

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-user-edit mr-2"></i>
                        Informasi Penilaian
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        {{-- KATEGORI PEKERJAAN --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Posisi / Kategori Pekerjaan
                                    <span class="text-danger">*</span>
                                </label>

                                @php
                                    $kategoriLabels = [
                                        'dokumen' => 'Document',
                                        'document' => 'Document',
                                        'document_controller' => 'Document Controller',
                                        'drafter' => 'Drafter',
                                        'permit' => 'Permit',
                                        'surveyor' => 'Surveyor',
                                        'waspang' => 'Waspang',
                                        'admin' => 'Admin',
                                        'coord_project' => 'Coord Project',
                                        'coord_logistic' => 'Coord Logistic',
                                        'logistic' => 'Logistic',
                                        'material_control' => 'Material Control',
                                    ];
                                @endphp

                                <select name="kategori" id="kategori" class="form-control" required>
                                    <option value="">Pilih Posisi</option>

                                    @foreach ($indikators->pluck('kategori')->filter()->unique()->sort() as $kategori)
                                        <option value="{{ $kategori }}"
                                            {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                            {{ $kategoriLabels[strtolower($kategori)] ?? ucwords(str_replace('_', ' ', $kategori)) }}
                                        </option>
                                    @endforeach
                                </select>

                                <small class="text-muted">
                                    Pilih posisi untuk menampilkan karyawan yang sesuai.
                                </small>
                            </div>
                        </div>

                        {{-- KARYAWAN --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Karyawan
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="user_id" id="user_id" class="form-control select2" required disabled>
                                    <option value="">Pilih posisi terlebih dahulu</option>

                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" data-position="{{ $employee->position }}"
                                            {{ old('user_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                            @if ($employee->employee_id)
                                                - {{ $employee->employee_id }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                <small id="employee-info" class="text-muted">
                                    Daftar karyawan akan menyesuaikan posisi.
                                </small>
                            </div>
                        </div>

                        {{-- PERIODE --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Periode Penilaian
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="period_id" class="form-control" required>
                                    <option value="">Pilih Periode</option>

                                    @foreach ($periods as $period)
                                        <option value="{{ $period->id }}"
                                            {{ old('period_id', $periods->first()->id ?? '') == $period->id ? 'selected' : '' }}>
                                            {{ $period->nama_periode }}
                                        </option>
                                    @endforeach
                                </select>

                                @if ($periods->isEmpty())
                                    <small class="text-danger">
                                        Belum ada periode KPI aktif.
                                    </small>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- INDIKATOR KPI --}}
            <div class="card card-outline card-info shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-list-check mr-2"></i>
                        Indikator Penilaian
                    </h3>
                </div>

                <div class="card-body">

                    {{-- PLACEHOLDER --}}
                    <div id="indikator-placeholder" class="text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <h5 class="font-weight-bold text-muted">
                            Belum Ada Indikator Dipilih
                        </h5>
                        <p class="text-muted mb-0">
                            Silakan pilih kategori pekerjaan untuk menampilkan indikator KPI.
                        </p>
                    </div>

                    {{-- JIKA INDIKATOR KOSONG --}}
                    @if ($indikators->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Belum ada indikator KPI aktif. Silakan tambahkan indikator terlebih dahulu.
                        </div>
                    @endif

                    {{-- DAFTAR INDIKATOR --}}
                    @foreach ($indikators as $indikator)
                        <div class="indikator-item mb-4 p-3 border rounded" data-kategori="{{ $indikator->kategori }}"
                            style="display:none;">

                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                                <div class="mb-2">
                                    <h6 class="font-weight-bold mb-1">
                                        <i class="fas fa-tasks text-info mr-1"></i>
                                        {{ $indikator->nama }}
                                    </h6>

                                    <small class="text-muted">
                                        {{ $indikator->deskripsi ?: 'Tidak ada deskripsi indikator.' }}
                                    </small>
                                </div>

                                <div class="text-right">
                                    <span class="badge badge-primary p-2">
                                        Bobot {{ $indikator->bobot }}%
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        {{ ucfirst($indikator->jenis) }}
                                    </small>
                                </div>
                            </div>

                            <input type="hidden" name="details[{{ $indikator->id }}][indicator_id]"
                                value="{{ $indikator->id }}">

                            {{-- TARGET DAN REALISASI --}}
                            @if ($indikator->jenis == 'target')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Target Pekerjaan
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input type="number" name="details[{{ $indikator->id }}][target]"
                                                class="form-control" min="0.01" step="0.01"
                                                value="{{ old('details.' . $indikator->id . '.target') }}"
                                                placeholder="Masukkan jumlah target">

                                            <small class="text-muted">
                                                Jumlah pekerjaan yang harus diselesaikan.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Realisasi Pekerjaan
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input type="number" name="details[{{ $indikator->id }}][realisasi]"
                                                class="form-control" min="0" step="0.01"
                                                value="{{ old('details.' . $indikator->id . '.realisasi') }}"
                                                placeholder="Masukkan jumlah realisasi">

                                            <small class="text-muted">
                                                Jumlah pekerjaan yang berhasil diselesaikan.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- PENILAIAN RUBRIK --}}
                                <div class="form-group">
                                    <label>Nilai Rubrik (1–5)</label>

                                    <select name="details[{{ $indikator->id }}][nilai_rubrik]" class="form-control">
                                        <option value="">Pilih Nilai</option>

                                        @foreach ([
            1 => 'Sangat Kurang',
            2 => 'Kurang',
            3 => 'Cukup',
            4 => 'Baik',
            5 => 'Sangat Baik',
        ] as $nilai => $label)
                                            <option value="{{ $nilai }}"
                                                {{ old('details.' . $indikator->id . '.nilai_rubrik') == $nilai ? 'selected' : '' }}>
                                                {{ $nilai }} - {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            {{-- BUKTI --}}
                            <div class="form-group">
                                <label>
                                    Bukti / Keterangan Penilaian
                                </label>

                                <textarea name="details[{{ $indikator->id }}][bukti]" class="form-control" rows="3"
                                    placeholder="Jelaskan hasil pekerjaan, pencapaian, atau bukti penilaian...">{{ old('details.' . $indikator->id . '.bukti') }}</textarea>
                            </div>

                            {{-- LAMPIRAN --}}
                            <div class="form-group mb-0">
                                <label>
                                    <i class="fas fa-paperclip mr-1"></i>
                                    Lampiran Bukti
                                </label>

                                <input type="file" name="details[{{ $indikator->id }}][file]"
                                    class="form-control-file" accept=".jpg,.jpeg,.png,.pdf,.xlsx,.xls">

                                <small class="text-muted">
                                    Format JPG, PNG, PDF, XLS, XLSX.
                                </small>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>

            {{-- EVALUASI KESELURUHAN --}}
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-comment-alt mr-2"></i>
                        Evaluasi Keseluruhan
                    </h3>
                </div>

                <div class="card-body">
                    <div class="form-group mb-0">
                        <label>Catatan Penilaian</label>

                        <textarea name="catatan" class="form-control" rows="4"
                            placeholder="Tuliskan evaluasi keseluruhan karyawan...">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between flex-wrap">

                    <a href="{{ route('coordinator.kpi.dashboard') }}" class="btn btn-secondary mb-2">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                    <div>
                        <button type="submit" name="status" value="draft" class="btn btn-outline-primary mr-2 mb-2">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Draft
                        </button>

                        <button type="submit" name="status" value="submitted" class="btn btn-primary mb-2">
                            <i class="fas fa-paper-plane mr-1"></i>
                            Ajukan Penilaian
                        </button>
                    </div>

                </div>
            </div>

        </form>
    </div>
@stop

@section('css')
    <style>
        .indikator-item {
            background: #fff;
            border-left: 4px solid #17a2b8 !important;
        }

        .indikator-item h6 {
            font-size: 15px;
        }

        .indikator-item label {
            font-size: 13px;
        }

        .card {
            border-radius: 8px;
        }

        .form-control {
            border-radius: 5px;
        }

        .indikator-item .badge {
            font-size: 12px;
        }
    </style>
@stop

@section('js')
    <script>
        $(function() {

            function tampilkanIndikator() {

                let kategori = $('#kategori').val();
                let jumlah = 0;

                $('.indikator-item').each(function() {

                    let item = $(this);
                    let cocok = kategori !== '' &&
                        String(item.attr('data-kategori')) === String(kategori);

                    item.toggle(cocok);

                    // Input indikator yang tidak dipilih tidak dikirim ke server.
                    item.find(':input').prop('disabled', !cocok);

                    if (cocok) {
                        jumlah++;
                    }
                });

                if (!kategori || jumlah === 0) {
                    $('#indikator-placeholder').show();

                    if (kategori && jumlah === 0) {
                        $('#indikator-placeholder p').text(
                            'Belum ada indikator aktif untuk kategori ini.'
                        );
                    } else {
                        $('#indikator-placeholder p').text(
                            'Silakan pilih kategori pekerjaan untuk menampilkan indikator KPI.'
                        );
                    }
                } else {
                    $('#indikator-placeholder').hide();
                }
            }

            $('#kategori').on('change', function() {
                tampilkanIndikator();
            });

            // Menampilkan kembali kategori setelah validasi gagal.
            tampilkanIndikator();

        });
    </script>

    <script>
        $(function() {

            const oldUserId = "{{ old('user_id') }}";

            // Pemetaan kategori indikator dengan posisi karyawan
            const positionMapping = {
                'dokumen': ['document', 'document controller'],
                'document': ['document', 'document controller'],
                'document_controller': ['document', 'document controller'],
                'drafter': ['drafter'],
                'permit': ['permit'],
                'surveyor': ['surveyor', 'waspang'],
                'waspang': ['surveyor', 'waspang'],
                'admin': ['admin'],
                'coord_project': ['coord project'],
                'coord_logistic': ['coord logistic'],
                'logistic': ['logistic'],
                'material_control': ['material control']
            };

            function normalize(value) {
                return String(value || '')
                    .toLowerCase()
                    .trim()
                    .replace(/[_-]+/g, ' ')
                    .replace(/\s+/g, ' ');
            }

            // Filter karyawan berdasarkan kategori
            function filterEmployees() {

                let kategori = normalize($('#kategori').val());
                let allowedPositions = positionMapping[kategori] || [kategori];

                let employeeSelect = $('#user_id');
                let selectedEmployee = employeeSelect.val();
                let jumlah = 0;

                employeeSelect.find('option').each(function() {

                    let option = $(this);

                    if (!option.val()) {
                        return;
                    }

                    let position = normalize(option.data('position'));

                    let cocok = kategori !== '' &&
                        allowedPositions.includes(position);

                    option.prop('disabled', !cocok);
                    option.prop('hidden', !cocok);

                    if (cocok) {
                        jumlah++;
                    }
                });

                // Reset pilihan jika karyawan tidak sesuai kategori
                if (selectedEmployee) {
                    let selectedOption = employeeSelect.find(
                        'option:selected'
                    );

                    if (selectedOption.prop('disabled')) {
                        employeeSelect.val(null);
                    }
                }

                if (kategori === '') {

                    employeeSelect.prop('disabled', true);
                    employeeSelect.val(null);

                    $('#employee-info').text(
                        'Pilih posisi terlebih dahulu.'
                    );

                } else {

                    employeeSelect.prop('disabled', false);

                    if (jumlah > 0) {
                        $('#employee-info').text(
                            jumlah + ' karyawan ditemukan.'
                        );
                    } else {
                        $('#employee-info').text(
                            'Belum ada karyawan dengan posisi ini.'
                        );
                    }
                }

                employeeSelect.trigger('change.select2');
            }

            // Filter indikator KPI
            function filterIndicators() {

                let kategori = normalize($('#kategori').val());
                let jumlah = 0;

                $('.indikator-item').each(function() {

                    let item = $(this);
                    let indikatorKategori = normalize(
                        item.attr('data-kategori')
                    );

                    let cocok = kategori !== '' &&
                        indikatorKategori === kategori;

                    item.toggle(cocok);

                    // Input indikator yang tidak sesuai tidak dikirim
                    item.find(':input').prop('disabled', !cocok);

                    if (cocok) {
                        jumlah++;
                    }
                });

                if (kategori === '' || jumlah === 0) {

                    $('#indikator-placeholder').show();

                    $('#indikator-placeholder p').text(
                        kategori === '' ?
                        'Silakan pilih kategori pekerjaan terlebih dahulu.' :
                        'Belum ada indikator untuk kategori ini.'
                    );

                } else {

                    $('#indikator-placeholder').hide();
                }
            }

            // Perubahan kategori
            $('#kategori').on('change', function() {

                filterEmployees();
                filterIndicators();

            });

            // Inisialisasi
            filterEmployees();
            filterIndicators();

            // Memulihkan pilihan karyawan setelah validasi gagal
            if (oldUserId) {
                $('#user_id').val(oldUserId).trigger('change');
            }

        });
    </script>

@stop
