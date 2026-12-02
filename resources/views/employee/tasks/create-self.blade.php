@extends('adminlte::page')

@section('title', 'Tambah Tugas Mandiri')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">
                <i class="fas fa-plus-circle text-primary mr-2"></i>
                Tambah Tugas Mandiri
            </h1>
            <p class="text-muted mb-0">
                Catat pekerjaan yang Anda lakukan atas inisiatif sendiri.
            </p>
        </div>
        <a href="{{ route('employee.tasks.index') }}" class="btn btn-outline-secondary shadow-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@stop

@section('content')
    <style>
        .task-form-card,
        .task-info-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .055);
            overflow: hidden;
        }

        .task-form-card .card-header,
        .task-info-card .card-header {
            background: #fff;
            border-bottom: 1px solid #edf0f4;
            padding: 18px 22px;
        }

        .task-form-card .card-body,
        .task-info-card .card-body {
            padding: 24px;
        }

        .task-form-card .card-footer {
            background: #fff;
            border-top: 1px solid #edf0f4;
            padding: 16px 22px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 18px;
        }

        .section-heading i {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ff;
            color: #007bff;
            margin-right: 10px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 7px;
        }

        .form-control {
            border-radius: 8px;
            border-color: #dfe3e8;
            min-height: 39px;
        }

        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 .15rem rgba(0, 123, 255, .12);
        }

        textarea.form-control {
            min-height: auto;
        }

        .required-mark {
            color: #dc3545;
        }

        .upload-area {
            background: #f8fafc;
            border: 1px dashed #b8c5d3;
            border-radius: 9px;
            padding: 16px;
        }

        .custom-file-label {
            border-radius: 7px;
        }

        .custom-file-label::after {
            border-radius: 0 7px 7px 0;
        }

        .info-step {
            display: flex;
            position: relative;
            padding-bottom: 22px;
        }

        .info-step:last-child {
            padding-bottom: 0;
        }

        .info-number {
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 50%;
            background: #eaf2ff;
            color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            margin-right: 12px;
        }

        .info-step:not(:last-child):after {
            content: '';
            position: absolute;
            left: 14px;
            top: 32px;
            bottom: 3px;
            width: 1px;
            background: #e2e8f0;
        }

        .info-step-title {
            font-size: 13px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 4px;
        }

        .info-step-description {
            font-size: 12px;
            line-height: 1.6;
            color: #87909a;
            margin: 0;
        }

        .note-box {
            background: #f0f7ff;
            border-radius: 9px;
            padding: 13px 15px;
            font-size: 12px;
            color: #42617e;
            line-height: 1.6;
        }

        @media(max-width:767.98px) {

            .task-form-card .card-body,
            .task-info-card .card-body {
                padding: 17px;
            }

            .task-form-card .card-footer {
                padding: 14px 17px;
            }
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Periksa kembali data yang Anda masukkan.
            </strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card task-form-card">
                <div class="card-header">
                    <div class="section-heading mb-0">
                        <i class="fas fa-clipboard-list"></i>
                        <div>
                            <div>Informasi Pekerjaan</div>
                            <small class="text-muted font-weight-normal">
                                Lengkapi informasi pekerjaan mandiri Anda.
                            </small>
                        </div>
                    </div>
                </div>

                <form action="{{ route('employee.tasks.store-self') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="section-heading">
                            <i class="fas fa-tasks"></i>
                            Informasi Tugas
                        </div>

                        <div class="form-group">
                            <label>Nama Cluster <span class="required-mark">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="Contoh: Perumahan Amara Depok" maxlength="255"
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Masukkan nama cluster atau lokasi pekerjaan.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Pekerjaan</label>
                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Jelaskan pekerjaan yang Anda lakukan...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Prioritas <span class="required-mark">*</span></label>
                            <select name="priority" class="form-control @error('priority') is-invalid @enderror" required>
                                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                    Medium
                                </option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                    High Priority
                                </option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Pekerjaan</label>
                                    <input type="date" name="start_date"
                                        class="form-control @error('start_date') is-invalid @enderror"
                                        value="{{ old('start_date') }}">
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tenggat Waktu</label>
                                    <input type="date" name="due_date"
                                        class="form-control @error('due_date') is-invalid @enderror"
                                        value="{{ old('due_date') }}">
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="section-heading">
                            <i class="fas fa-file-alt"></i>
                            Hasil dan Bukti Pekerjaan
                        </div>

                        <div class="form-group">
                            <label>Catatan Hasil Pekerjaan</label>
                            <textarea name="note" rows="5" class="form-control @error('note') is-invalid @enderror"
                                placeholder="Jelaskan hasil pekerjaan yang sudah Anda selesaikan...">{{ old('note') }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Catatan wajib dilengkapi sebelum tugas dikirim ke Coordinator.
                            </small>
                        </div>

                        <div class="form-group mb-0">
                            <label>Upload Bukti Pekerjaan</label>
                            <div class="upload-area">
                                <div class="text-center mb-3">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                    <div class="font-weight-bold text-dark">
                                        Lampirkan bukti pekerjaan
                                    </div>
                                    <small class="text-muted">
                                        Pilih foto, dokumen, atau laporan pekerjaan.
                                    </small>
                                </div>

                                <div class="custom-file">
                                    <input type="file" name="evidence" id="evidence"
                                        class="custom-file-input @error('evidence') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
                                    <label class="custom-file-label" for="evidence">
                                        Pilih file bukti pekerjaan
                                    </label>
                                </div>
                                @error('evidence')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX. Maksimal 10 MB.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                        <a href="{{ route('employee.tasks.index') }}" class="btn btn-light border mt-1">
                            <i class="fas fa-times mr-1"></i> Batal
                        </a>

                        <div class="mt-1">
                            <button type="submit" name="action" value="draft" formnovalidate
                                class="btn btn-outline-secondary mr-2"
                                onclick="return confirm('Simpan pekerjaan ini sebagai draft?')">
                                <i class="fas fa-save mr-1"></i> Simpan Draft
                            </button>

                            <button type="submit" name="action" value="submit" class="btn btn-primary"
                                onclick="return confirm('Kirim tugas ini kepada Coordinator untuk diperiksa?')">
                                <i class="fas fa-paper-plane mr-1"></i> Kirim Tugas
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card task-info-card">
                <div class="card-header">
                    <h5 class="font-weight-bold mb-1">
                        <i class="fas fa-info-circle text-info mr-2"></i>
                        Informasi dan Alur
                    </h5>
                    <small class="text-muted">
                        Tahapan pemeriksaan tugas mandiri.
                    </small>
                </div>

                <div class="card-body">
                    <div class="info-step">
                        <div class="info-number">1</div>
                        <div>
                            <div class="info-step-title">Catat Pekerjaan</div>
                            <p class="info-step-description">
                                Masukkan pekerjaan yang sudah Anda lakukan sendiri dan sertakan nama cluster.
                            </p>
                        </div>
                    </div>

                    <div class="info-step">
                        <div class="info-number">2</div>
                        <div>
                            <div class="info-step-title">Simpan Draft atau Kirim</div>
                            <p class="info-step-description">
                                Draft dapat disimpan tanpa catatan dan bukti. Lengkapi keduanya sebelum mengirim tugas.
                            </p>
                        </div>
                    </div>

                    <div class="info-step">
                        <div class="info-number">3</div>
                        <div>
                            <div class="info-step-title">Pemeriksaan Coordinator</div>
                            <p class="info-step-description">
                                Tugas yang dikirim akan diperiksa oleh Coordinator yang berwenang.
                            </p>
                        </div>
                    </div>

                    <div class="info-step">
                        <div class="info-number">4</div>
                        <div>
                            <div class="info-step-title">Persetujuan HRD</div>
                            <p class="info-step-description">
                                Setelah disetujui Coordinator, tugas diteruskan ke HRD untuk persetujuan akhir.
                            </p>
                        </div>
                    </div>

                    <div class="note-box mt-4">
                        <i class="fas fa-lightbulb mr-1"></i>
                        <strong>Tips:</strong>
                        Pastikan nama cluster, catatan pekerjaan, dan bukti sesuai agar proses pemeriksaan berjalan lancar.
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('.custom-file-input').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(
                    fileName || 'Pilih file bukti pekerjaan'
                );
            });
        });
    </script>
@stop
