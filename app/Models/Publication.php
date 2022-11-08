<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $table = 'technical_publications';

    protected $fillable = [
        'name',
        'description',
        'date',
        'type',
        'status',
        'doc_path',
        'created_by',
        'updated_by'
    ];

    protected $appends = [
        'file_path'
    ];

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFilePathAttribute()
    {
        if ($this->doc_path) {
            return get_store_file($this->doc_path);
        }

        return null;
    }
}
