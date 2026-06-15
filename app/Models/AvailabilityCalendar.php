<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilityCalendar extends Model
{
    protected $table = 'availability_calendar';
    protected $fillable = ['date', 'status', 'notes'];
    
    const STATUS_AVAILABLE = 'available';
    const STATUS_UNAVAILABLE = 'unavailable';
    const STATUS_PENDING = 'pending';
}
