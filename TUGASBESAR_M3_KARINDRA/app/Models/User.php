<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    protected $fillable = ['nama', 'email', 'no_hp', 'password'];
    protected $hidden = ['password', 'remember_token'];
}
