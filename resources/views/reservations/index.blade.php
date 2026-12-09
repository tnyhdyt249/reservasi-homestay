@extends('layouts.app')
@section('content')
<h4 class="mb-3">Kelola Reservasi, Check-In & Check-Out</h4>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Tamu</th>
                    <th>Kamar</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td class="fw-bold">{{ $r->kode_booking }}</td>
                    <td>{{ $r->user->name }}<br><small class="text-muted">{{ $r->user->no_hp }}</small></td>
                    <td>Kamar {{ $r->room->nomor_kamar }}</td>
                    <td>{{ $r->check_in_date }} s/d {{ $r->check_out_date }} ({{ $r->total_malam }} mlm)</td>
                    <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td><span class="badge bg-primary">{{ strtoupper($r->status) }}</span></td>
                    <td>
                        <form action="{{ route('reservations.status', $r->id) }}" method="POST" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                <option value="confirmed" {{ $r->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="checked_in" {{ $r->status === 'checked_in' ? 'selected' : '' }}>Check-In</option>
                                <option value="checked_out" {{ $r->status === 'checked_out' ? 'selected' : '' }}>Check-Out</option>
                                <option value="cancelled" {{ $r->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button class="btn btn-sm btn-success">Simpan</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada transaksi reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection