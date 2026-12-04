<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'reservation_id',
        'user_id',
        'amount',
        'currency',
        'payment_method',
        'conversation_id',
        'payment_id',
        'token',
        'status',
        'error_message',
        'paid_at',

    ];

    protected $casts = [

        'amount' => 'decimal:2',
        'paid_at' => 'datetime',

    ];

    protected $hidden = [

        'token',

    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}