<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'metode', 'jumlah_bayar', 'bukti_transfer', 'status', 'catatan_admin',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}