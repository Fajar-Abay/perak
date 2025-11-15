<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    protected $table = 'hargas';

    protected $guarded =[];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function riwayats()
    {
        return $this->hasMany(Riwayat::class);
    }
    
}
