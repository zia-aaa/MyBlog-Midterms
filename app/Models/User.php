<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'status_id'
    ];

    public function blogs() {
        return $this->hasMany(Blog::class);
    }

    public function status() {
        return $this->belongsTo(Status::class);
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }
    
}
