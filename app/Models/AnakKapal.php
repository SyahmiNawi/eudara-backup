<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnakKapal extends Model
{
    protected $table = 'anak_kapal';

    protected $fillable = [
    	'penugasan_pesawat_id',
    	'crew_id',
    	'catatan'
    ];

    public function user()
    {
    	return $this->belongsTo(User::class, 'crew_id');
    }
}
