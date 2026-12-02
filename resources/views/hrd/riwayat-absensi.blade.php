@extends('adminlte::page')

@section('title', 'Riwayat Absensi')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="font-weight-bold mb-0">
                <i class="fas fa-history mr-2"></i> Riwayat Absensi
            </h1>
            <small class="text-muted">Seluruh aktivitas absensi karyawan MCB</small>
        </div>
        <a href="{{ route('hrd.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@stop

@section('content')
    <div class="container-fluid">

        {{-- FILTER RIWAYAT ABSENSI --}}
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-filter mr-2 text-primary"></i>
                    Filter Riwayat Absensi
                </h3>
            </div>

            <div class="card-body">
                <form action="{{ route('hrd.riwayat-absensi') }}" method="GET">
                    <div class="row">

                        {{-- SEARCH --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama Karyawan</label>
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau email..." value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- POSITION --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Position</label>
                                <select name="position" class="form-control">
                                    <option value="">Semua Position</option>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position }}"
                                            {{ request('position') == $position ? 'selected' : '' }}>
                                            {{ $position }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- VENDOR --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Vendor</label>
                                <select name="vendor" class="form-control">
                                    <option value="">Semua Vendor</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor }}"
                                            {{ request('vendor') == $vendor ? 'selected' : '' }}>
                                            {{ $vendor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- REGION --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Region</label>
                                <select name="region" class="form-control">
                                    <option value="">Semua Region</option>
                                    @foreach ($regions as $region)
                                        <option value="{{ $region }}"
                                            {{ request('region') == $region ? 'selected' : '' }}>
                                            {{ $region }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- TANGGAL --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Absensi</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="d-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search mr-1"></i> Filter
                                </button>

                                <a href="{{ route('hrd.riwayat-absensi') }}" class="btn btn-secondary">
                                    <i class="fas fa-sync-alt mr-1"></i> Reset
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>


        {{-- TABEL RIWAYAT ABSENSI --}}
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-history mr-2 text-primary"></i>
                    Aktivitas Absensi Karyawan
                </h3>
                <div class="card-tools">
                    <span class="badge badge-primary">
                        {{ $riwayat->total() }} Data
                    </span>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Karyawan</th>
                            <th>Email</th>
                            <th>Position</th>
                            <th>Vendor</th>
                            <th>Region</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Foto Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Foto Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $index => $absensi)
                            <tr>
                                <td>{{ $riwayat->firstItem() + $index }}</td>

                                <td>
                                    <div class="font-weight-bold">
                                        {{ $absensi->name }}
                                    </div>
                                </td>

                                <td>{{ $absensi->email }}</td>
                                <td>{{ $absensi->position ?? '-' }}</td>
                                <td>{{ $absensi->vendor ?? '-' }}</td>
                                <td>{{ $absensi->region ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}
                                </td>

                                <td>{{ $absensi->jam_masuk ?? '-' }}</td>

                                {{-- FOTO MASUK --}}
                                <td class="text-center">
                                    @if ($absensi->foto_masuk)
                                        <img src="{{ route('foto.absensi', [
                                            'folder' => 'masuk',
                                            'filename' => basename($absensi->foto_masuk),
                                        ]) }}"
                                            alt="Foto Masuk" class="img-thumbnail foto-absensi" data-toggle="modal"
                                            data-target="#modalFotoAbsensi"
                                            data-foto="{{ route('foto.absensi', [
                                                'folder' => 'masuk',
                                                'filename' => basename($absensi->foto_masuk),
                                            ]) }}"
                                            data-judul="Foto Absensi Masuk - {{ $absensi->name }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>{{ $absensi->jam_keluar ?? '-' }}</td>

                                {{-- FOTO KELUAR --}}
                                <td class="text-center">
                                    @if ($absensi->foto_keluar)
                                        <img src="{{ route('foto.absensi', [
                                            'folder' => 'keluar',
                                            'filename' => basename($absensi->foto_keluar),
                                        ]) }}"
                                            alt="Foto Keluar" class="img-thumbnail foto-absensi" data-toggle="modal"
                                            data-target="#modalFotoAbsensi"
                                            data-foto="{{ route('foto.absensi', [
                                                'folder' => 'keluar',
                                                'filename' => basename($absensi->foto_keluar),
                                            ]) }}"
                                            data-judul="Foto Absensi Keluar - {{ $absensi->name }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($absensi->status_masuk === 'terlambat')
                                        <span class="badge badge-warning">Terlambat</span>
                                    @elseif($absensi->status_masuk === 'tepat_waktu')
                                        <span class="badge badge-success">Tepat Waktu</span>
                                    @else
                                        <span class="badge badge-secondary">
                                            {{ $absensi->status_masuk ?? 'Belum Ada Status' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">
                                        Tidak ada data riwayat absensi.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer clearfix">
                <div class="float-left text-muted">
                    <small>
                        Menampilkan {{ $riwayat->firstItem() ?? 0 }}
                        - {{ $riwayat->lastItem() ?? 0 }}
                        dari {{ $riwayat->total() }} data.
                    </small>
                </div>

                <div class="float-right">
                    {{ $riwayat->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

        {{-- MODAL FOTO ABSENSI --}}
        <div class="modal fade" id="modalFotoAbsensi" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold" id="judulFotoAbsensi">
                            Foto Absensi
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body text-center">
                        <img src="" id="gambarFotoAbsensi" class="img-fluid rounded shadow-sm"
                            style="max-height: 70vh; object-fit: contain;" alt="Foto Absensi">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- STYLE DAN SCRIPT --}}
        @section('css')
            <style>
                .foto-absensi {
                    width: 65px;
                    height: 65px;
                    object-fit: cover;
                    cursor: pointer;
                    transition: transform 0.2s ease;
                }

                .foto-absensi:hover {
                    transform: scale(1.08);
                    border-color: #007bff;
                }
            </style>
        @stop

        @section('js')
            <script>
                $(document).ready(function() {
                    $('.foto-absensi').on('click', function() {
                        let foto = $(this).data('foto');
                        let judul = $(this).data('judul');

                        $('#gambarFotoAbsensi').attr('src', foto);
                        $('#judulFotoAbsensi').text(judul);
                    });

                    $('#modalFotoAbsensi').on('hidden.bs.modal', function() {
                        $('#gambarFotoAbsensi').attr('src', '');
                    });
                });
            </script>
        @stop


    </div>
@stop
