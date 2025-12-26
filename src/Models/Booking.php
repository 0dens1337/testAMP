<?php

namespace Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    public $timestamps = false;
    protected $fillable = ['event_id', 'user_id', 'created_at'];
}