<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title_ar',
        'excerpt_ar',
        'body_ar',
        'image',
        'category_ar',
        'author_name',
        'published_at',
        'read_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'read_count' => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
