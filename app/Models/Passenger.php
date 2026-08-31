<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Passenger extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reservation_id',
        'title',
        'name',
        'identity_type',
        'identity_number',
        'seat_number',
        'ticket_number',
        'check_in_status',
        'check_in_at'
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
