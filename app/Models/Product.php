<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'service_id',
        'name',
        'description',
        'price',
        'image',
        'status'
    ];

    // Relationship
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
