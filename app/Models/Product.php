<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'name',
        'slug',
        'description',
        'image',
        'barcode',
        'price',
        'unit',
        'production_price',
        'quantity',
        'status',
        'created_at',
        'updated_at',
        'categories_id',
        'typeorder',
        'meta_title',
        'meta_desc',
        'meta_key',

    ];

    public function Categories() {
        return $this->belongsTo(Categories::class, 'categories_id');
    }

    public function Price(){
        return $this->hasMany(Price::class,'id');
    }
    public function Finishing(){
        return $this->hasMany(Finishing::class,'id');
    }
}
