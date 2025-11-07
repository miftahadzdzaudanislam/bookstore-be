<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    
    protected $fillable = [
        'title', 
        'description', 
        'author', 
        'price', 
        'stock', 
        'cover_image', 
        'category_id'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
