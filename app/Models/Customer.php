<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Customer extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'name',
        'email',
        'phone',
        'address',
        'user_id',
        'regencies_id',
        'created_at',
        'updated_at',
    ];

    public function Regencies() {
        return $this->belongsTo(Regencies::class, 'regencies_id');
    }
}
