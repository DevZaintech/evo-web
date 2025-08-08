<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BCategories extends Model
{

    protected $table = 'big_categories';
    protected $primaryKey = 'id';
    protected $fillable = [
        "id",
        "name",
        "image",
        "created_at",
        "updated_at",
    ];

    // untuk relasi one To Many
    public function Categories(){
        return $this->hasMany(Categories::class,'id');
    }
}
