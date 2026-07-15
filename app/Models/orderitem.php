<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'orderitems'; // nama tabel asli tanpa underscore

    protected $fillable = ['order_id', 'menu_id', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // subtotal tidak disimpan di kolom, dihitung otomatis
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }
}