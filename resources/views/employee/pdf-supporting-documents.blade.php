<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Pengajuan Cuti Karyawan</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 15mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 15px;
        }

        .header h3 {
            margin: 0;
            font-size: 12px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        td,
        th {
            border: 1px solid #444;
            padding: 6px;
            vertical-align: top;
        }

        .section {
            background: #e8e8e8;
            font-weight: bold;
        }

        .label {
            width: 28%;
            font-weight: bold;
        }

        .signature {
            height: 75px;
            text-align: center;
            vertical-align: bottom;
        }

        .signature strong {
            display: block;
            margin-bottom: 45px;
        }

        .note {
            font-size: 9px;
            line-height: 1.5;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>PT GAPURA CIPTA PERSADA</h2>
        <h3>FORM PENGAJUAN CUTI KARYAWAN</h3>
        <p>MCB &amp; GCP</p>
    </div>

    <table>
        <tr>
            <td class="label">Form No.</td>
            <td>CUTI/{{ $data['employee_id'] }}/{{ date('Ymd') }}</td>
            <td class="label">Tanggal Pengajuan</td>
            <td>{{ $data['request_date'] }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="label">Nama Karyawan</td>
            <td>{{ $data['employee_name'] }}</td>
            <td class="label">NIK / Employee ID</td>
            <td>{{ $data['employee_id'] }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td>{{ $data['position'] }}</td>
            <td class="label">Vendor</td>
            <td>{{ $data['vendor'] }}</td>
        </tr>
        <tr>
            <td class="label">Area / Project</td>
            <td>{{ $data['region'] }}</td>
            <td class="label">Nama Coordinator</td>
            <td>{{ $data['coordinator_name'] ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">No. HP Aktif</td>
            <td colspan="3">{{ $data['phone'] ?: '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="4" class="section">A. DETAIL PENGAJUAN CUTI</td>
        </tr>
        <tr>
            <td class="label">Jenis Cuti</td>
            <td colspan="3">{{ $data['leave_type'] }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Mulai</td>
            <td>{{ $data['start_date'] }}</td>
            <td class="label">Tanggal Selesai</td>
            <td>{{ $data['end_date'] }}</td>
        </tr>
        <tr>
            <td class="label">Jumlah Hari Kerja</td>
            <td>{{ $data['total_days'] ?: '-' }} hari</td>
            <td class="label">Tanggal Masuk Kembali</td>
            <td>{{ $data['return_date'] ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Sisa Cuti</td>
            <td colspan="3">{{ $data['leave_balance'] ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alasan / Keperluan Cuti</td>
            <td colspan="3">{{ $data['reason'] }}</td>
        </tr>
        <tr>
            <td class="label">Pekerjaan / Tugas yang Dialihkan</td>
            <td colspan="3">{{ $data['handover_tasks'] ?: '-' }}</td>
        </tr>
    </table>

    <p class="note">
        Dengan mengajukan cuti ini, saya menyatakan bahwa tanggal cuti telah
        dikoordinasikan dengan pihak terkait dan pekerjaan akan diserahterimakan
        sebelum cuti dimulai.
    </p>

    <table>
        <tr>
            <td colspan="4" class="section">B. PERSETUJUAN DAN TANDA TANGAN</td>
        </tr>
        <tr>
            <td class="signature">
                <strong>PEMOHON / KARYAWAN</strong>
                Nama: {{ $data['employee_name'] }}<br>
                Tanggal: ....................
            </td>
            <td class="signature">
                <strong>COORDINATOR AREA</strong>
                Nama: {{ $data['coordinator_name'] ?: '....................' }}<br>
                Tanggal: ....................
            </td>
            <td class="signature">
                <strong>COORDINATOR DIVISI</strong>
                Nama: ....................<br>
                Tanggal: ....................
            </td>
            <td class="signature">
                <strong>PROJECT MANAGER (PM)</strong>
                Nama: ....................<br>
                Tanggal: ....................
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="2" class="section">C. VERIFIKASI HRD</td>
        </tr>
        <tr>
            <td class="label">Status Pengajuan</td>
            <td>☐ Disetujui &nbsp;&nbsp;&nbsp; ☐ Ditolak</td>
        </tr>
        <tr>
            <td class="label">Saldo Cuti</td>
            <td>................................................</td>
        </tr>
        <tr>
            <td class="label">Catatan HRD</td>
            <td style="height:45px;"></td>
        </tr>
        <tr>
            <td class="label">Tanggal Verifikasi</td>
            <td>................................................</td>
        </tr>
    </table>

    <p class="note">
        <strong>Catatan:</strong><br>
        1. Pengajuan cuti disampaikan minimal 3 hari kerja sebelum tanggal cuti,
        kecuali kondisi mendesak atau cuti khusus.<br>
        2. Karyawan hanya dapat melaksanakan cuti setelah memperoleh persetujuan
        dari pihak terkait.<br>
        3. Karyawan wajib melakukan koordinasi dan serah terima pekerjaan
        sebelum cuti dimulai.
    </p>

</body>

</html>
