<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Group;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with('comments', 'tags')->latest()->get();
        $events = []; // atau ambil dari database
        $members = []; // atau ambil dari database
        return view('home.index', compact('posts', 'events', 'members'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
        'category' => 'required|in:Pemrograman,Design,Operating Sistem',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('groups', 'public');
    }

    Group::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imagePath,
        'category' => $request->category,
    ]);

    return redirect()->route('groups.index')->with('success', 'Group berhasil dibuat!');
}

}
