<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryCategory extends Model
{
    protected $table = 'gallery_categories';
    protected $fillable = ['name', 'slug', 'status'];
    
    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'category_id');
    }
}
