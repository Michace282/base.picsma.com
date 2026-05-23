<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryPrice extends Model
{
    protected $fillable = ['country', 'currency', 'print_cost', 'stretch_cost', 'markup'];
}