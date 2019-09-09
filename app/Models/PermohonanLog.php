<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanLog extends Model
{
    protected $table = 'permohonan_logs';

    protected $fillable = [
    	'permohonan_id',
    	'pengguna_id',
    	'message'
    ];

  	public function permohonan()
  	{
  		return $this->belongsTo(Permohonan::class, 'permohonan_id');
  	}

  	public function user()
  	{
  		return $this->belongsTo(User::class, 'pengguna_id');
  	}
}
