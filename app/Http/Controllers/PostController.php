<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Group; // <-- Tambahkan ini
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('comments', 'tags')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function store(Request $request, $groupId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        \App\Models\Post::create([
            'title' => 'Chat',
            'content' => $request->message,
            'group_id' => $groupId,
        ]);

        return back();
    }

    // Untuk upload gambar via paste
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5000',
        ]);

        $path = $request->file('image')->store('posts', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    // Like post (persistent, per user)
    public function like(Post $post)
    {
        $userId = auth()->id();
        if (!$post->likedBy($userId)) {
            $post->likes()->create(['user_id' => $userId]);
        }
        return back();
    }

    // Save/unsave post (persistent, per user)
    public function save(Request $request, $id)
    {
        $saved = session('saved_posts', []);
        if (in_array($id, $saved)) {
            // Unsave
            $saved = array_diff($saved, [$id]);
        } else {
            // Save
            $saved[] = $id;
        }
        session(['saved_posts' => $saved]);
        return back();
    }

    // Show posts by tag
    public function showTag($tag)
    {
        $tagModel = Tag::where('name', $tag)->firstOrFail();
        $posts = $tagModel->posts()->with('comments', 'tags')->latest()->get();
        return view('tags.index', compact('posts', 'tag'));
    }

    // Delete post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return back()->with('success', 'Post berhasil dihapus.');
    }

    public static function getProfilePhoto($author)
    {
        $myName = session('profile_name', 'Satria');
        if (strtolower($author) === strtolower($myName)) {
            return session('profile_photo') ?: 'https://i.pravatar.cc/120';
        }
        $key = 'profile_photo_' . md5($author);
        if (!session()->has($key)) {
            $random = rand(1, 70);
            session([$key => "https://i.pravatar.cc/120?img=$random"]);
        }
        return session($key);
    }
}
