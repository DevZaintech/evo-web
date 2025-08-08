<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_item';
    protected $primaryKey = 'id';
    protected $fillable =[
        'id',
        'price',
        'quantity',
        'product_id',
        'order_id',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function Order()
    {
        return $this->belongsTo(Order::class,'order_id');
    }

    public function OrderFinishing(){
        return $this->hasMany(OrderFinishing::class,'id');
    }
}
