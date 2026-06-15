<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventType extends Model
{
    protected $table = 'event_types';
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'button_text',
        'button_link',
        'sort_order',
        'status',
    ];
    
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'event_type_id');
    }
}
