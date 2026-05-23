<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = ['title', 'description', 'preview'];

    public function paintings()
    {
        return $this->belongsToMany(Painting::class);
    }
}