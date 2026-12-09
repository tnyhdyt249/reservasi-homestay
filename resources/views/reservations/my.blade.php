@extends('layouts.app')
@section('content')
<h4 class="mb-3">Reservasi Saya</h4>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Kamar</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td class="fw-bold">{{ $r->kode_booking }}</td>
                    <td>{{ $r->room->nomor_kamar }} ({{ $r->room->tipe_kamar }})</td>
                    <td>{{ $r->check_in_date }}</td>
                    <td>{{ $r->check_out_date }}</td>
                    <td>{{ $r->total_malam }} Malam</td>
                    <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td><span class="badge bg-info text-dark">{{ strtoupper($r->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Anda belum memiliki reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection