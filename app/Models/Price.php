<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $table = 'price';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'nominal',
        'min',
        'max',
        'note',
        'created_at',
        'updated_at',
        'deleted_at',
        'product_id',
    ];

    public function Product() {
        return $this->belongsTo(Product::class, 'product_id');
    }

    
}
