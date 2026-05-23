<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $fillable = ['name', 'url', 'api_token', 'allowed_authors', 'allowed_styles', 'allowed_collections', 'language', 'currency'];

    protected $casts = [
        'allowed_authors' => 'array',
        'allowed_styles' => 'array',
        'allowed_collections' => 'array',
    ];
}