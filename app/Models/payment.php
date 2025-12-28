<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id','method','amount','status','ref_no'
    ];

    // Relasi: Payment milik satu Order
    public function order() {
        return $this->belongsTo(Order::class);
    }
}