<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'nama',
        'alamat',
        'email',
        'no_hp',
        'qr_customer_path',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
