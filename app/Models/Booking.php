<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'customer_name',
        'room_number',
        'room_type',
        'checkin_date',
        'checkout_date'
    ];
}