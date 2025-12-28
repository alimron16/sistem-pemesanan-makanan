<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['category_id', 'code', 'name', 'price', 'stock', 'is_active', 'description', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Menu muncul di banyak OrderItem
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    // Scope: hanya menu yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
