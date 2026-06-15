<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_items';
    protected $fillable = ['category_id', 'name', 'description', 'price', 'image', 'status'];
    
    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }
}
