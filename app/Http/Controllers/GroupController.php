<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    // Menampilkan daftar group (dengan search + viewAll)
    public function index(Request $request)
    {
        // Query params
        $search  = trim((string) $request->query('search', ''));
        // Parse boolean: menerima 1/0, true/false, on/off
        $viewAll = filter_var($request->query('viewAll', false), FILTER_VALIDATE_BOOLEAN);

        // Base query (search-aware)
        $baseQuery = Group::query();
        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Semua group (sudah ter-filter kalau ada search)
        $groups = $baseQuery->orderBy('created_at', 'desc')->get();

        // Default tampilan: 4 item saja (kalau kurang dari 4 hasil search, tambahkan dari group lain)
        $groupsLimited = $groups->take(4);
        if ($groupsLimited->count() < 4) {
            $remain = 4 - $groupsLimited->count();

            $others = Group::query()
                ->when($search !== '', function ($q) use ($search) {
                    // Ambil yang tidak match search untuk melengkapi 4 item
                    $q->where('title', 'not like', "%{$search}%")
                      ->where('description', 'not like', "%{$search}%");
                })
                ->orderBy('created_at', 'desc')
                ->take($remain)
                ->get();

            $groupsLimited = $groupsLimited->merge($others);
        }

        // Kategori (batasi 4 agar rapi di section)
        $groupsPemrograman = Group::where('category', 'Pemrograman')
            ->orderBy('created_at', 'desc')->take(4)->get();

        $groupsDesign = Group::where('category', 'Design')
            ->orderBy('created_at', 'desc')->take(4)->get();

        // Pastikan konsisten dengan nilai kategori yang kamu simpan di DB
        $groupsOS = Group::where('category', 'Operating Sistem')
            ->orderBy('created_at', 'desc')->take(4)->get();

        // Kirim SEMUA variabel yang dipakai di Blade
        return view('groups.index', compact(
            'groups',           // untuk View All
            'groupsLimited',    // default 4 item
            'groupsPemrograman',
            'groupsDesign',
            'groupsOS',
            'viewAll',
            'search'
        ));
    }

    // Form tambah group
    public function create()
    {
        return view('groups.create');
    }

    // Simpan group baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
            'category'    => 'required|string|in:Pemrograman,Design,Operating Sistem',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('groups', 'public');
        }

        Group::create([
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $imagePath,
            'category'    => $request->category,
            'members'     => 0, // default
        ]);

        return redirect()->route('groups.index')->with('success', 'Group berhasil dibuat!');
    }

    // Join group (pakai session sederhana)
    public function join(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $joined = session('joined_groups', []);
        if (!in_array($id, $joined)) {
            $joined[] = $id;
            session(['joined_groups' => $joined]);
            $group->increment('members');
        }

        return back();
    }

    // List group berdasarkan kategori
    public function category($category)
    {
        $groups = Group::where('category', $category)->get();
        return view('groups.category', compact('groups', 'category'));
    }

    // Halaman posts per group
    public function posts($groupId)
    {
        $group = \App\Models\Group::findOrFail($groupId);
        $posts = \App\Models\GroupPost::where('group_id', $group->id)->orderBy('created_at')->get();

        return view('groups.posts', compact('group', 'posts'));
    }
}
