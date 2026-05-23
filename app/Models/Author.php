<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = ['name', 'photo', 'birth_year', 'death_year', 'biography'];

    public function paintings()
    {
        return $this->hasMany(Painting::class);
    }
}