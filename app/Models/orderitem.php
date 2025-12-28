<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id','menu_id','qty','price','subtotal'
    ];

    // Relasi: Item milik satu Order
    public function order() {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Item milik satu Menu
    public function menu() {
        return $this->belongsTo(Menu::class);
    }
}