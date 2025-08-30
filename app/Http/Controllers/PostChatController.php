<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostChat; // Model sesuai migration kamu
use App\Models\Group; // Tambahkan ini untuk model Group

class PostChatController extends Controller
{
    public function store(Request $request, $groupId)
    {
        $request->validate([
            'message' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        PostChat::create([
            'group_id' => $groupId,
            'author_id' => auth()->id(),
            'message' => $request->message,
            'image' => $imagePath,
        ]);

        return back();
    }

    public function index($groupId)
    {
        $group = Group::findOrFail($groupId);
        $posts = PostChat::where('group_id', $groupId)->orderBy('created_at')->get();
        return view('groups.posts', compact('group', 'posts'));
    }
}
