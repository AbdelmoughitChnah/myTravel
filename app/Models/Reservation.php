<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'trip_id',
        'status',
        'fname',
        'lname',
        'countryOfResidence',
        'phoneNumber',
        'email',
        'dateReservation',
        'numberNight',
        'numberOfAdults',
        'numberOfChilds',
        'howdiduknowaboutus',
        'user_id',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
