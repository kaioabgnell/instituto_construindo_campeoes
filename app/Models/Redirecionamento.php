<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirecionamento extends Model
{
    protected $fillable = ['de', 'para', 'codigo', 'hits'];

    protected $casts = ['codigo' => 'integer', 'hits' => 'integer'];
}
