<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regencies extends Model
{

    protected $table = 'regencies';
    protected $primaryKey = 'id';
    protected $fillable = [
        "id",
        "name",
        "province_id",
    ];

    // untuk relasi one To Many
    public function Customer(){
        return $this->hasMany(Customer::class,'id');
    }
}
