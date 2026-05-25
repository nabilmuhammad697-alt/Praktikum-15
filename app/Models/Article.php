<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'user_id'
    ];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi Many-to-Many ke Tag
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // Relasi ke User/Penulis
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
