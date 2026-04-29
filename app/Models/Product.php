<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'discount_percent',
        'stock',
        'image'
    ];

    /**
     * Аксессор для получения цены со скидкой
     */
    public function getFinalPriceAttribute()
    {
        if ($this->discount_percent > 0) {
            return round($this->price * (1 - $this->discount_percent / 100), 2);
        }
        return $this->price;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}