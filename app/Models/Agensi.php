<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agensi extends Model
{
    protected $table = 'agensi';

    protected $fillable = ['nama', 'option'];
}
