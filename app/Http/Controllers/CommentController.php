<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required',
            'post_id' => 'required'
        ]);

        $data = $request->only(['comment']);
        $data['user_id'] = Auth::id();
        $data['post_id'] = $request->post_id;

        Comment::create($data);

        return redirect()->route('post.show', ['post' => $request->post_id]);
    }
}
