<?php

namespace Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    public $timestamps = false;
    protected $fillable = ['name', 'total_seats'];
}