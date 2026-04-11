<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'customer_name',
        'room_number',
        'amount',
        'payment_method'
    ];
}