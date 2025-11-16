<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'profile_photo', 'role'
    ];

    public $timestamps = true;

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }
}
