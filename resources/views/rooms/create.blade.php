@extends('layouts.app')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header fw-bold">Tambah Data Kamar</div>
    <div class="card-body">
        <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar" class="form-control" placeholder="Contoh: 101" required>
            </div>
            <div class="mb-3">
                <label>Tipe Kamar</label>
                <select name="tipe_kamar" class="form-select" required>
                    <option value="Standard">Standard</option>
                    <option value="Deluxe">Deluxe</option>
                    <option value="Suite">Suite</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Harga per Malam (Rp)</label>
                    <input type="number" name="harga_per_malam" class="form-control" min="50000" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" class="form-control" min="1" value="2" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Deskripsi Fasilitas</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label>Foto Kamar</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia">Tersedia</option>
                    <option value="perawatan">Perawatan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Kamar</button>
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection