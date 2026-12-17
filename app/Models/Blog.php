<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'body'
    ];

    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, 'blog_tag');
    }

    public function comments() {
        return $this->hasMany(Comment::class)->latest();
    }
    
}
