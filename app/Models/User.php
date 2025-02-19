<?php

namespace App\Models;

use App\Models\Gred;
use App\Models\Negeri;
use App\Models\Jawatan;
use App\Models\Pengkalan;
use App\Models\KategoriPengguna;
use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notifiable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable, EntrustUserTrait;

    protected $fillable = [
        'email',
        'nama',
        'nama_panggilan',
        'jawatan_id',
        'no_kp',
        'no_badan',
        'gred_id',
        'pengkalan_id',
        'negeri_id',
        'jantina',
        'bangsa',
        'password',
        'no_phone',
        'remarks',
        'profile_path'
    ];

    protected $with = ['jawatans'];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $appends = [
        'fake_password', 'current_role'
    ];

    public function sendPasswordResetNotification($token){
        // $this->notify(new MyCustomResetPasswordNotification($token)); <--- remove this, use Mail instead like below

        $data = [
            $this->email
        ];

        Mail::send('emails.reset-password', [
            'name'      => $this->nama,
            'reset_url'     => route('password.reset', ['token' => $token]),
        ], function($message) use($data){
            $message->subject('Lupa Kata Laluan');
            $message->to($data[0]);
        });
    }

    public function greds()
    {
        return $this->belongsTo(Gred::class, 'gred_id');
    }

    public function jawatans()
    {
        return $this->belongsTo(Jawatan::class, 'jawatan_id');
    }

    // public function kategoris()
    // {
    //     return $this->belongsTo(KategoriPengguna::class, 'kategori_id');
    // }

    public function pengkalans()
    {
        return $this->belongsTo(Pengkalan::class, 'pengkalan_id');
    }

    public function negeris()
    {
        return $this->belongsTo(Negeri::class, 'negeri_id');
    }

    public function getFakePasswordAttribute()
    {
        return md5("secret");
    }

    public function getCurrentRoleAttribute()
    {
        $role = $this->roles;
        if(isset($role[0])) return $role[0]['display_name'];
        return null;
    }

    public function getFirstNameAttribute()
    {
        return ucwords($this->attributes['first_name']);
    }
}
