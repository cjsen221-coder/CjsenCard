<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model {
    protected $fillable = ['title', 'excerpt', 'content', 'image', 'published_at', 'blog_category_id'];

    protected $casts = ['published_at' => 'date'];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now()->toDateString());
    }
}
