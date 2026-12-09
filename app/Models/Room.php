<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_per_malam',
        'kapasitas',
        'deskripsi',
        'foto',
        'status',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}