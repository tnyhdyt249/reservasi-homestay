@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Laporan Okupansi Kamar</h4>
    <a href="{{ route('laporan.okupansi', ['bulan' => $bulan, 'tahun' => $tahun, 'export_pdf' => 1]) }}" class="btn btn-danger">
        Cetak PDF
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('laporan.okupansi') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label>Bulan</label>
                <select name="bulan" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">Tampilkan Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow-sm"><div class="card-body">
            <h6>Tingkat Okupansi</h6><h3>{{ $tingkatOkupansi }}%</h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm"><div class="card-body">
            <h6>Total Malam Terisi</h6><h3>{{ $totalMalamTerisi }} Malam</h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-white shadow-sm"><div class="card-body">
            <h6>Total Pendapatan</h6><h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
        </div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Malam</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td>{{ $t->kode_booking }}</td>
                    <td>{{ $t->user->name }}</td>
                    <td>{{ $t->room->nomor_kamar }}</td>
                    <td>{{ $t->check_in_date }}</td>
                    <td>{{ $t->check_out_date }}</td>
                    <td>{{ $t->total_malam }}</td>
                    <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection