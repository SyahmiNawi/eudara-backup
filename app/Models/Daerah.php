<?php

namespace App\Models;

use App\Models\Negeri;
use Illuminate\Database\Eloquent\Model;

class Daerah extends Model
{
    protected $table = 'daerah';

    protected $fillable = [
    	'daerah',
        'negeri_id'
    ];

    public function negeri()
    {
        return $this->belongsTo(Negeri::class, 'negeri_id');
    }
}
