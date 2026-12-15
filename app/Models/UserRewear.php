<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class UserRewear extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'user_rewear';

    protected $primaryKey = 'ID_USER';

    public $timestamps = false;

    protected $fillable = [
        'NAMA',
        'EMAIL',
        'PASSWORD',
        'ALAMAT',
        'NO_HP',
        'ROLE',
    ];

    protected $hidden = [
        'PASSWORD',
    ];

    public function getAuthPasswordName()
    {
        return 'PASSWORD';
    }

    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }

    public function pesanans()
    {
        return $this->hasMany(
            Pesanan::class,
            'ID_USER',
            'ID_USER'
        );
    }

    // Relasi ke keranjang belanja
    public function cart()
    {
        return $this->hasOne(
            Cart::class,
            'user_id',
            'ID_USER'
        );
    }
}
