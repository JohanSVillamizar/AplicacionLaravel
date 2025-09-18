<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'event_name',
        'event_date',
        'event_max_capacity',
        'event_speaker_name',
        'event_location_name',
        'event_meetup_link',
        'event_is_virtual',
    ];
}
