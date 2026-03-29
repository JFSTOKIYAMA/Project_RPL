<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'action',
        'notes',
        'old_status',
        'new_status',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
