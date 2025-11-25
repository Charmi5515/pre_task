<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    
     protected $fillable = [
        'user_id','customer_name','customer_email','booking_date',
        'booking_type','booking_slot','start_at','end_at'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];
}
