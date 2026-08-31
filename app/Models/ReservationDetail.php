<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'option_id',
        'price',
        'quantity'
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}
