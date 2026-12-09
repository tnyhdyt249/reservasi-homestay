@extends('layouts.app')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header fw-bold">Edit Kamar {{ $room->nomor_kamar }}</div>
    <div class="card-body">
        <form action="{{ route('rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar" value="{{ $room->nomor_kamar }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tipe Kamar</label>
                <select name="tipe_kamar" class="form-select" required>
                    @foreach(['Standard', 'Deluxe', 'Suite'] as $tipe)
                        <option value="{{ $tipe }}" {{ $room->tipe_kamar === $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Harga per Malam (Rp)</label>
                    <input type="number" name="harga_per_malam" value="{{ $room->harga_per_malam }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" value="{{ $room->kapasitas }}" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Deskripsi Fasilitas</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ $room->deskripsi }}</textarea>
            </div>
            <div class="mb-3">
                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia" {{ $room->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="perawatan" {{ $room->status === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Kamar</button>
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection