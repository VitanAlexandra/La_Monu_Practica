<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery';
    protected $fillable = ['title', 'category_id', 'image', 'status'];
    
    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }
}
