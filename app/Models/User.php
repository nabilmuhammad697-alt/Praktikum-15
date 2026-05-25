<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'bio'
    ];

    // Relasi profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // Relasi artikel
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
