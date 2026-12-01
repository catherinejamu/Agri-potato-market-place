<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'farmer_id',
        'name',
        'description',
        'grade',
        'price_per_kg',
        'stock_quantity',
        'image',
        'status',
    ];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
