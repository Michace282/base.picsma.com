<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'slug', 'type'];

    public function paintings()
    {
        return $this->belongsToMany(Painting::class, 'painting_tag');
    }
}