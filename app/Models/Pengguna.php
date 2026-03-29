<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table ='pengguna';
    protected $fillable = ['nama','email','password','alamat','nomer_telepon','telepon_lain','ktp','image_ktp'];

    protected $hidden = [
        'password',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    protected $casts = [
        'password' => 'hashed',
    ];
}