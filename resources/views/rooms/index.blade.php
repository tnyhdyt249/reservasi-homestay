@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Kamar Hotel/Homestay</h4>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ Tambah Kamar</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>No. Kamar</th>
                    <th>Tipe</th>
                    <th>Harga/Malam</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td>
                        @if($room->foto)
                            <img src="{{ asset('storage/' . $room->foto) }}" width="80" class="rounded">
                        @else
                            <span class="text-muted small">Tidak ada foto</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $room->nomor_kamar }}</td>
                    <td>{{ $room->tipe_kamar }}</td>
                    <td>Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}</td>
                    <td>{{ $room->kapasitas }} Orang</td>
                    <td>
                        <span class="badge bg-{{ $room->status === 'tersedia' ? 'success' : 'warning' }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada data kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection