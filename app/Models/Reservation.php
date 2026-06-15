<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $fillable = ['name', 'email', 'phone', 'event_type_id', 'guests', 'date', 'message', 'status'];
    
    public function eventType()
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }
}
