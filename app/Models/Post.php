<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\Access\Authorizable;


class Post extends Model
{
    use HasFactory, Authorizable;
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'cover_image',
        'status'
    ];

    // Génère le slug automatiquement
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->slug = Str::slug($post->title) . '-' . uniqid();
        });
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function images()
    {
        return $this->hasMany(PostImage::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Est-ce que l'utilisateur connecté a liké ?
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }
}
