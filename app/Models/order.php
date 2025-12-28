<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_no','user_id','status','grand_total','source'
    ];

    // Relasi: Order punya banyak item
    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi: Order punya banyak pembayaran
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    // Relasi: Order dibuat oleh User (kasir/admin)
    public function cashier() {
        return $this->belongsTo(User::class,'user_id');
    }

    // Relasi: Order milik user (umum, untuk laporan)
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}