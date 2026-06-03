<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Furniture extends Model
{
     protected $table = 'furniture';
     
     protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'thumbnail',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function images()
    {
        return $this->hasMany(FurnitureImage::class);
    }
}
