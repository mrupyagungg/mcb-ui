@extends('adminlte::page')

@section('title', 'Pengajuan Cuti')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">
                <i class="fas fa-file-alt text-primary mr-2"></i>
                Form Pengajuan Cuti
            </h1>
            <p class="text-muted mb-0">Isi formulir pengajuan cuti karyawan MCB & GCP.</p>
        </div>
    </div>
@stop

@section('content')
    @php
        $user = Auth::user();
    @endphp

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu isi:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="formPengajuanCuti" action="{{ route('employee.supportingdocuments.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf

        {{-- IDENTITAS KARYAWAN --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user mr-2"></i>Identitas Karyawan
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Nama Karyawan</label>
                        <input type="text" name="employee_name" class="form-control"
                            value="{{ old('employee_name', $user->name) }}" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>NIK / Employee ID</label>
                        <input type="text" name="employee_id" class="form-control"
                            value="{{ old('employee_id', $user->id_number ?? $user->employee_id) }}" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Jabatan</label>
                        <input type="text" name="position" class="form-control"
                            value="{{ old('position', $user->position ?? 'Employee') }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Vendoor</label>
                            <input type="text" name="vendor" class="form-control"
                                value="{{ old('vendor', $user->vendor ?? '') }}" placeholder="Enter vendor" readonly>
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Area / Project</label>
                        <input type="text" name="region" class="form-control" value="{{ old('region', $user->region) }}"
                            readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Nama Coordinator Area</label>
                        <input type="text" name="coordinator_name" class="form-control"
                            value="{{ old('coordinator_name') }}" placeholder="Nama Coordinator Area">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>No. HP Aktif</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Tanggal Pengajuan</label>
                        <input type="date" name="request_date" class="form-control"
                            value="{{ old('request_date', date('Y-m-d')) }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL CUTI --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-calendar-alt mr-2"></i>A. Detail Pengajuan Cuti
                </h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Jenis Cuti</label>
                    <div class="row">
                        @foreach (['Cuti Tahunan', 'Cuti Khusus', 'Cuti Melahirkan', 'Cuti Sakit', 'Lainnya'] as $jenis)
                            <div class="col-md-4 mb-2">
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="jenis{{ $loop->index }}" name="leave_type"
                                        class="custom-control-input jenis-cuti" value="{{ $jenis }}"
                                        {{ old('leave_type') == $jenis ? 'checked' : '' }} required>
                                    <label class="custom-control-label" for="jenis{{ $loop->index }}">
                                        {{ $jenis }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" class="form-control"
                            value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" class="form-control"
                            value="{{ old('end_date') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Jumlah Hari Kerja</label>
                        <input type="number" name="total_days" id="total_days" class="form-control"
                            value="{{ old('total_days') }}" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Tanggal Masuk Kembali</label>
                        <input type="date" name="return_date" id="return_date" class="form-control"
                            value="{{ old('return_date') }}" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Sisa Cuti (Jika Ada)</label>
                        <input type="text" name="leave_balance" class="form-control"
                            value="{{ old('leave_balance') }}" placeholder="Akan diverifikasi HRD">
                    </div>
                </div>

                <div class="form-group">
                    <label>Alasan / Keperluan Cuti</label>
                    <textarea name="reason" class="form-control" rows="3" required>{{ old('reason') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Pekerjaan / Tugas yang Dialihkan Selama Cuti</label>
                    <textarea name="handover_tasks" class="form-control" rows="3"
                        placeholder="Jelaskan pekerjaan yang akan dialihkan">{{ old('handover_tasks') }}</textarea>
                </div>

                <div id="suratDokterSection" class="form-group d-none">
                    <label>Surat Keterangan Dokter</label>
                    <span class="text-danger">*</span>
                    <input type="file" name="medical_certificate" class="form-control-file" id="medical_certificate"
                        accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Wajib untuk pengajuan cuti sakit.</small>
                </div>
                {{-- GENERATE PDF --}}
                <div class="mt-4 pt-3 border-top">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Setelah data pengajuan diisi, generate formulir PDF untuk dicetak
                        dan ditandatangani oleh pihak terkait. Kamu tidak perlu mengunggah
                        dokumen terlebih dahulu untuk membuat PDF.
                    </div>

                    <button type="submit" formaction="{{ route('employee.supportingdocuments.generate') }}"
                        formtarget="_blank" formmethod="POST" formnovalidate class="btn btn-danger btn-lg">
                        <i class="fas fa-file-pdf mr-1"></i>
                        Generate & Download PDF
                    </button>
                </div>
            </div>
        </div>

        {{-- UPLOAD DOKUMEN --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-cloud-upload-alt mr-2"></i>Upload Dokumen
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Upload formulir yang sudah dicetak dan ditandatangani
                    oleh pihak yang terkait.
                </div>

                <div class="form-group">
                    <label>Formulir Pengajuan Cuti yang Sudah Ditandatangani</label>
                    <span class="text-danger">*</span>
                    <input type="file" name="signed_form" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    <small class="text-muted">Format PDF, JPG, atau PNG. Maksimal 5 MB.</small>
                </div>

                <div class="form-group">
                    <label>Bukti Konfirmasi Izin kepada Coordinator Area</label>
                    <span class="text-danger">*</span>
                    <input type="file" name="coordinator_confirmation" class="form-control-file"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="form-group mb-0">
                    <label>Surat Keterangan Dokter (Jika Cuti Sakit)</label>
                    <input type="file" name="medical_certificate_upload" class="form-control-file"
                        id="medical_certificate_upload" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="card card-light">
            <div class="card-body">
                <h6 class="font-weight-bold">
                    <i class="fas fa-info-circle text-info mr-1"></i>Catatan Pengajuan
                </h6>
                <ul class="mb-0 pl-3">
                    <li>Pengajuan cuti disampaikan minimal 3 hari kerja sebelum tanggal cuti, kecuali keadaan mendesak atau
                        khusus.</li>
                    <li>Karyawan wajib melakukan koordinasi dan serah terima pekerjaan sebelum cuti.</li>
                    <li>Cuti dapat dilaksanakan setelah mendapatkan persetujuan pihak terkait.</li>
                    <li>Pengajuan cuti sakit wajib disertai surat keterangan dokter.</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-body text-right">
                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-undo mr-1"></i>Reset
                </button>
                <button type="submit" class="btn btn-success btn-lg"
                    onclick="return confirm('Apakah seluruh dokumen sudah lengkap dan formulir sudah ditandatangani?')">
                    <i class="fas fa-paper-plane mr-1"></i>Submit Pengajuan
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            function hitungHariCuti() {
                const mulai = $('#start_date').val();
                const selesai = $('#end_date').val();

                if (!mulai || !selesai) {
                    $('#total_days').val('');
                    $('#return_date').val('');
                    return;
                }

                const start = new Date(mulai + 'T00:00:00');
                const end = new Date(selesai + 'T00:00:00');

                if (end < start) {
                    $('#end_date').val('');
                    $('#total_days').val('');
                    $('#return_date').val('');
                    alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
                    return;
                }

                let jumlah = 0;
                let tanggal = new Date(start);

                while (tanggal <= end) {
                    const hari = tanggal.getDay();

                    if (hari !== 0 && hari !== 6) {
                        jumlah++;
                    }

                    tanggal.setDate(tanggal.getDate() + 1);
                }

                $('#total_days').val(jumlah);

                let masuk = new Date(end);
                masuk.setDate(masuk.getDate() + 1);

                while (masuk.getDay() === 0 || masuk.getDay() === 6) {
                    masuk.setDate(masuk.getDate() + 1);
                }

                const tahun = masuk.getFullYear();
                const bulan = String(masuk.getMonth() + 1).padStart(2, '0');
                const hari = String(masuk.getDate()).padStart(2, '0');

                $('#return_date').val(`${tahun}-${bulan}-${hari}`);
            }

            $('#start_date, #end_date').on('change', hitungHariCuti);

            function toggleSuratDokter() {
                const sakit = $('input[name="leave_type"]:checked').val() === 'Cuti Sakit';

                $('#suratDokterSection').toggleClass('d-none', !sakit);
                $('#medical_certificate').prop('required', sakit);
                $('#medical_certificate_upload').prop('required', sakit);
            }

            $('.jenis-cuti').on('change', toggleSuratDokter);

            hitungHariCuti();
            toggleSuratDokter();
        });
    </script>
@stop
