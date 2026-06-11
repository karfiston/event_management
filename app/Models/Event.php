<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'name',
        'date',
        'location'
    ];

    public function bookings()
{
    return $this->hasMany(Booking::class, 'client_id');
}
}
