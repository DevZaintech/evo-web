<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{

    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $fillable = [
        "id",
        "name",
        "slug",
        "created_at",
        "updated_at",
        "bcategories_id",
        "image",
        "icon",
    ];

    // untuk relasi one To Many
    public function Product(){
        return $this->hasMany(Product::class,'id');
    }

    public function BCategories() {
        return $this->belongsTo(BCategories::class, 'bcategories_id');
    }
}
