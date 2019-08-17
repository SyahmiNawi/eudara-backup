<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationBlast extends Model
{
    protected $fillable = [
        'title',
        'body',
        'type',
        'item_id',
        'remarks',
        'sent_by',
        'origin_blast'
    ];

    protected $appends = ['by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public static function getNeedHiddenColumn()
    {
        return [
            'remarks',
            'sent_by'
        ];
    }

    public function getByAttribute(){
        return $this->user->username;
    }
}
