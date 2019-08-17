<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorActivity extends Model
{
    protected $fillable = [
        'error_message',
        'error_code',
        'error_line',
        'error_file',
        'error_trace',
    ];
}
