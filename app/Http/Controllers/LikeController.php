<?php

namespace App\Http\Controllers;

use App\Models\Post;

//use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        $like = $post->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            // Déjà liké → on retire le like
            $like->delete();
            $message = 'Like retiré';
        } else {
            // Pas encore liké → on ajoute
            $post->likes()->create(['user_id' => auth()->id()]);
            $message = 'Article liké !';
        }

        return back()->with('success', $message);
    }
}
