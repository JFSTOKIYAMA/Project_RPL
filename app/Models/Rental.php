<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'hp_id',
        'pengguna_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
        'bukti_transfer',
    ];

    public function hp()
    {
        return $this->belongsTo(Hp::class);
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function histories()
    {
        return $this->hasMany(RentalHistory::class);
    }
}
