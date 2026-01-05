<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $posts = Post::when($search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%');
        })->paginate(6);

        return view('welcome', ['posts' => $posts]);
    }

    public function myPost()
    {
        $posts = Post::where('user_id', Auth::id())->get();
        return view('post.index', ['posts' => $posts]);
    }

    public function show($post)
    {
        $post = Post::with(['user', 'comments'])->find($post);

        return view('post.show', ['post' => $post]);
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'thumbnail' => 'image|mimes:png,jpg,jpeg|max:2048',
            'title' => 'required',
            'content' => 'required',
        ]);

        try {
            $data = $request->only(['title', 'content']);
            $data['user_id'] = Auth::id();
            $data['slug'] = Str::slug($data['title']);

            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('thumbnails'), $thumbnailName);
                $data['thumbnail'] = $thumbnailName;
            }

            Post::create($data);

            return redirect()->route('post.create')->with('success', 'Post created successfully');
        } catch (Exception $e) {
            return redirect()->route('post.create')->with('error', $e->getMessage());
        }
    }

    public function edit(Post $post)
    {
        return view('post.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'thumbnail' => 'nullable',
            'title' => 'required',
            'content' => 'required',
        ]);

        if (!empty($request->thumbnail)) {
            $request->validate([
                'thumbnail' => 'image|mimes:png,jpg,jpeg|max:2048',
            ]);
        }

        try {
            $data = $request->only(['title', 'content']);
            $data['user_id'] = Auth::id();
            $data['slug'] = Str::slug($data['title']);

            $post = Post::find($post->id);

            if ($request->hasFile('thumbnail')) {

                if (!empty($post->thumbnail)) {
                    $thumbnailPath = public_path('thumbnails/' . $post->thumbnail);
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                }

                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('thumbnails'), $thumbnailName);
                $data['thumbnail'] = $thumbnailName;
            }

            $post->update($data);
            return redirect()->route('post.edit', ['post' => $post->id])->with('success', 'Post updated successfully');
        } catch (Exception $e) {
            return redirect()->route('post.edit', ['post' => $post->id])->with('error', $e->getMessage());
        }
    }

    public function destroy(Post $post) {
        if (!empty($post->thumbnail)) {
            $thumbnailPath = public_path('thumbnails/' . $post->thumbnail);
            if(file_exists($thumbnailPath)) {
                unlink($thumbnailPath);
            }
        }
        $post->delete();
        return redirect()->route('home')->with('success', 'Post deleted successfully');
    }
}
