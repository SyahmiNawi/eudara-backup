<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jawatan extends Model
{
    protected $table = 'jawatan';

    protected $fillable = [
        'kod',
        'nama',
    ];
}
