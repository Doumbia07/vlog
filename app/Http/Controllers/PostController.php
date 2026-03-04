<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 'published')
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|min:3|max:255',
            'content'      => 'required|min:10',
            'cover_image'  => 'nullable|image|max:2048',
            'images.*'     => 'nullable|image|max:2048',
            'status'       => 'required|in:draft,published',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $post = auth()->user()->posts()->create([
            'title'       => $request->title,
            'content'     => $request->content,
            'cover_image' => $coverPath,
            'status'      => $request->status,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('post-images', 'public');
                $post->images()->create([
                    'image_path' => $path,
                    'order'      => $index,
                ]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Article créé avec succès !');
    }

    public function show(Post $post)
    {
        $post->load('user', 'images', 'comments.user', 'likes');
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $request->validate([
            'title'       => 'required|min:3|max:255',
            'content'     => 'required|min:10',
            'cover_image' => 'nullable|image|max:2048',
            'images.*'    => 'nullable|image|max:2048',
            'status'      => 'required|in:draft,published',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $post->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $post->update([
            'title'       => $request->title,
            'content'     => $request->content,
            'cover_image' => $post->cover_image,
            'status'      => $request->status,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('post-images', 'public');
                $post->images()->create([
                    'image_path' => $path,
                    'order'      => $index,
                ]);
            }
        }

        return redirect()->route('posts.show', $post)->with('success', 'Article mis à jour !');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        if ($post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
        }
        foreach ($post->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $post->delete();

        return redirect()->route('dashboard')->with('success', 'Article supprimé !');
    }
}
