<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'jeniskerajinan_id',
        'name',
        'slug',
        'images',
        'description',
        'weight',
        'price',
        'is_active',
        'is_featured',
        'in_stock',
        'on_sale'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function jeniskerajinan()
    {
        return $this->belongsTo(Jeniskerajinan::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
