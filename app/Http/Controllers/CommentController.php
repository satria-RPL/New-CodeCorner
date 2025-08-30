<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        \App\Models\Comment::create([
            'post_id' => $request->post_id,
            'author' => $request->author ?? 'Anonymous',
            'content' => $request->content
        ]);
        return back();
    }
}
