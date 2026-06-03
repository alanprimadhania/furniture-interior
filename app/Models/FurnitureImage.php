<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FurnitureImage extends Model
{
     protected $fillable = [
        'furniture_id',
        'image',
    ];
    public function furniture()
    {
        return $this->belongsTo(Furniture::class);
    }
}
