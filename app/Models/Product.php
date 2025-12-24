<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'umkm_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'status',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
