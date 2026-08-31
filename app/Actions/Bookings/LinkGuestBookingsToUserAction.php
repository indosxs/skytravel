<?php

namespace App\Actions\Bookings;

use App\Models\Reservation;
use App\Models\User;

class LinkGuestBookingsToUserAction
{
    public function execute(User $user)
    {
        // Find all reservations where user_id is null and email matches the user's email
        // and link them to the logged-in/registered user.
        Reservation::whereNull('user_id')
            ->where('customer_email', $user->email)
            ->update(['user_id' => $user->id]);
    }
}
