<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightLog extends Model
{
   protected $fillable = [
    'flight_number',
    'airline',
    'from',
    'to',
    'status',
    'note',
];

}
