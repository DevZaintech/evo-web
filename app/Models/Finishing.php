<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Finishing extends Model
{
    protected $table = 'finishing';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'name',
        'nominal',
        'max',
        'ading',
        'product_id',
        'created_at',
        'updated_at',

    ];

    public function Product() {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function OrderFinishing(){
        return $this->hasMany(OrderFinishing::class,'id');
    }
}
