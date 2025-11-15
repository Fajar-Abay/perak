<?php
// app/Models/Riwayat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Riwayat extends Model
{
    protected $fillable = [
        'harga_id', 'harga_beli', 'harga_jual', 'tanggal', 'bulan', 'tahun'
    ];

    protected $casts = [
        'tanggal' => 'date', // Cast ke Carbon instance
        'harga_beli' => 'float',
        'harga_jual' => 'float',
    ];

    public function harga()
    {
        return $this->belongsTo(Harga::class);
    }

    // Accessor untuk memastikan tanggal selalu Carbon instance
    protected function tanggal(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value),
            set: fn ($value) => Carbon::parse($value)->format('Y-m-d'),
        );
    }
}
