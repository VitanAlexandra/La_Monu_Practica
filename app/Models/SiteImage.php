<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteImage extends Model
{
    protected $table = 'site_images';
    protected $fillable = [
        'key',
        'label',
        'image_path',
    ];
}
