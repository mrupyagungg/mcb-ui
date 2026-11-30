 @extends('adminlte::page')

 @section('title', 'Rekapitulasi KPI')

 @section('content_header')
     <h1 class="font-weight-bold">
         <i class="fas fa-chart-bar text-primary mr-2"></i>
         Rekapitulasi KPI
     </h1>
     <p class="text-muted">Hasil penilaian KPI karyawan berdasarkan periode.</p>
 @stop

 @section('content')
     @if (session('success'))
         <div class="alert alert-success">{{ session('success') }}</div>
     @endif

     <div class="card card-outline card-primary shadow-sm">
         <div class="card-header">
             <h3 class="card-title font-weight-bold">Filter Periode</h3>
         </div>
         <div class="card-body">
             <form method="GET" action="{{ route('hrd.kpi.rekapitulasi') }}">
                 <div class="row align-items-end">
                     <div class="col-md-5">
                         <label>Periode KPI</label>
                         <select name="period_id" class="form-control">
                             <option value="">Semua Periode</option>
                             @foreach ($periods as $period)
                                 <option value="{{ $period->id }}"
                                     {{ (string) $periodId === (string) $period->id ? 'selected' : '' }}>
                                     {{ $period->nama_periode }}
                                 </option>
                             @endforeach
                         </select>
                     </div>
                     <div class="col-md-3">
                         <button type="submit" class="btn btn-primary">
                             <i class="fas fa-filter mr-1"></i> Tampilkan
                         </button>
                         <a href="{{ route('hrd.kpi.rekapitulasi') }}" class="btn btn-secondary">
                             Reset
                         </a>
                     </div>
                 </div>
             </form>
         </div>
     </div>

     <div class="card shadow-sm">
         <div class="card-header">
             <h3 class="card-title font-weight-bold">
                 <i class="fas fa-list mr-2"></i> Hasil Penilaian
             </h3>
         </div>

         <div class="card-body table-responsive">
             <table class="table table-bordered table-hover">
                 <thead class="thead-light">
                     <tr class="text-center">
                         <th width="50">No</th>
                         <th>Employee ID</th>
                         <th>Nama Karyawan</th>
                         <th>Posisi</th>
                         <th>Region</th>
                         <th>Tanggal Penilaian</th>
                         <th>Periode</th>
                         <th>Nilai Akhir</th>
                         <th>Status</th>
                     </tr>
                 </thead>
                 <tbody>
                     @forelse($rekapitulasi as $item)
                         <tr>
                             <td class="text-center">{{ $loop->iteration }}</td>
                             <td>{{ $item->employee_id ?? '-' }}</td>
                             <td>{{ $item->name }}</td>
                             <td>{{ $item->position ?? '-' }}</td>
                             <td>{{ $item->region ?? '-' }}</td>
                             <td class="text-center">
                                 {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}
                             </td>
                             <td>{{ $item->nama_periode }}</td>
                             <td class="text-center font-weight-bold">
                                 {{ $item->nilai_akhir !== null ? number_format($item->nilai_akhir, 2) : '-' }}
                             </td>
                             <td class="text-center">
                                 @if ($item->status === 'submitted')
                                     <span class="badge badge-success">Submitted</span>
                                 @elseif($item->status === 'approved')
                                     <span class="badge badge-primary">Approved</span>
                                 @else
                                     <span class="badge badge-secondary">{{ ucfirst($item->status) }}</span>
                                 @endif
                             </td>
                         </tr>
                     @empty
                         <tr>
                             <td colspan="9" class="text-center text-muted py-4">
                                 Belum ada data penilaian KPI.
                             </td>
                         </tr>
                     @endforelse
                 </tbody>
             </table>
         </div>
     </div>
 @stop

 @section('css')
     <style>
         .table th,
         .table td {
             vertical-align: middle;
             font-size: 13px;
         }
     </style>
 @stop
