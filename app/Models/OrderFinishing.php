<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderFinishing extends Model
{
    protected $table = 'order_finishing';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'finis_price',
        'itemOrder_id',
        'finishing_id',
        'created_at',
        'updated_at',
        'deleted_at',

    ];

    public function OrderItem() {
        return $this->belongsTo(OrderItem::class, 'itemOrder_id');
    }

    public function Finishing() {
        return $this->belongsTo(Finishing::class, 'finishing_id');
    }
}
