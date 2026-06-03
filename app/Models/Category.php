<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];
    public function furniture()
    {
        return $this->hasMany(Furniture::class);
    }
}
