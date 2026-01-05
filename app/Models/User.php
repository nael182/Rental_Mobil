<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = ['nama','email','password','role'];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}