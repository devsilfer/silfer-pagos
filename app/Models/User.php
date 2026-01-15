<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    static $rules = [
        'role_id' => 'required',
        'username' => 'required',
        'password' => 'required',
        'nroidenti' => 'required',
        'nombres' => 'required',
        'apellidos' => 'required',
        'correo' => 'required',
        'celular' => 'required',
        'status' => 'required',
    ];

    protected $fillable = [
        'role_id',
        'username',
        'password',
        'nroidenti',
        'nombres',
        'apellidos',
        'correo',
        'celular',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        // 'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->hasOne('App\Models\Role', 'id', 'role_id');
    }
}
