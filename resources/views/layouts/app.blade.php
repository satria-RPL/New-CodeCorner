<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Komunitas</title>
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>
    {{-- magnific-popup --}}
    <link rel="stylesheet" href="{{ asset('assets/css/magnific.css') }}">
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-dark text-gray-200" x-data="{ sidebarOpen: false }">
    <!-- Navbar -->
    <header class="flex items-center px-4 py-3 bg-dark border-b border-[#2a2a2a] fixed w-full z-50"
        style="left: 0; top: 0;">
        <!-- Hamburger Button (mobile only) -->
        <button @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden mr-2 p-2 rounded hover:bg-purple-900/40 flex-shrink-0">
            <svg class="w-6 h-6 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <!-- Konten Kanan Navbar -->
        <div class="flex items-center flex-1 min-w-0">
            <!-- Logo (desktop only) -->
            <div class="hidden lg:flex items-center space-x-2 mr-4">
                <img src="{{ asset('assets/image/logo.png') }}" alt="Logo"
                    class="w-8 h-8 rounded-full object-cover">
                <h1 class="text-lg font-bold text-purple-300">CodeCorner</h1>
            </div>
            <!-- Search (desktop only) -->
            <div class="hidden lg:block relative flex-1">
                <input type="text" placeholder="Search..."
                    class="bg-[#1a1a1a] border border-[#2a2a2a] text-gray-300 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-purple-600 w-full">
                <span class="absolute left-3 top-2.5 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"></line>
                    </svg>
                </span>
            </div>
            <!-- Notification & Profile (desktop only) -->
            @php
                $profilePhoto = session('profile_photo')
                    ? asset('storage/' . session('profile_photo'))
                    : 'https://i.pravatar.cc/40';
                $profileName = session('profile_name') ?? 'User';
            @endphp
            <div class="hidden lg:flex items-center space-x-2 ml-4">
                <button class="relative p-2 rounded-full hover:bg-purple-900/40">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-purple-500 rounded-full"></span>
                </button>
                <img src="{{ $profilePhoto }}" class="w-8 h-8 rounded-full object-cover" alt="user">
                <span class="text-sm font-medium">{{ $profileName }}</span>
            </div>
        </div>
    </header>

    <div class="pt-[56px] lg:pt-[72px]">
        <div class="grid grid-cols-1 lg:grid-cols-[18rem_1fr_18rem] min-h-[calc(100vh-72px)]">
            <!-- Sidebar kiri -->
            <aside
                class="fixed top-0 left-0 w-72 h-full bg-dark border-r border-[#2a2a2a] flex flex-col px-4 py-4
    transform transition-transform duration-300 ease-in-out
    -translate-x-full z-[60]
    lg:static lg:translate-x-0 lg:z-auto lg:top-auto lg:left-auto lg:w-72
    lg:sticky lg:top-[72px] lg:h-[calc(100vh-72px)] lg:overflow-hidden"
                :class="{ 'translate-x-0': sidebarOpen }">
                <div class="flex flex-col space-y-2 mt-16 lg:mt-0">
                    <!-- Home -->
                    <a href="/"
                        class="flex items-center space-x-3 text-white hover:bg-purple-900/40 py-2 px-4 rounded-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7m-9 9V9m0 12h6m-6 0H6a2 2 0 01-2-2V10m16 12h-3a2 2 0 01-2-2v-6" />
                        </svg>
                        <span>Home</span>
                    </a>

                    <!-- Posts -->
                    <a href="/posts"
                        class="flex items-center space-x-3 text-white hover:bg-purple-900/40 py-2 px-4 rounded-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Posts</span>
                    </a>

                    <!-- Group -->
                    <a href="/groups"
                        class="flex items-center space-x-3 text-white hover:bg-purple-900/40 py-2 px-4 rounded-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                        <span>Group</span>
                    </a>

                    <!-- Popular -->
                    <a href="/popular"
                        class="flex items-center space-x-3 text-white hover:bg-purple-900/40 py-2 px-4 rounded-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1.5c0 1.5-1.5 3-3 4.5-1.5 1.5-3 3-3 6a6 6 0 0012 0c0-3-1.5-4.5-3-6-1.5-1.5-3-3-3-4.5V3z" />
                        </svg>
                        <span>Popular</span>
                    </a>
                    <!-- Your Groups Card (Sidebar Kiri) -->
                    <div class="mt-6 bg-card rounded-xl p-4 shadow border border-purple-800">
                        <h3 class="text-sm font-semibold text-gray-200 mb-3">Your Groups</h3>
                        <div class="space-y-3 max-h-48 overflow-y-auto scrollbar-hidden">
                            @php
                                $joinedGroups = \App\Models\Group::whereIn('id', session('joined_groups', []))->get();
                            @endphp
                            @forelse($joinedGroups as $group)
                                <a href="{{ route('groups.posts', $group->id) }}"
                                    class="flex items-center gap-3 p-2 rounded-lg hover:bg-purple-900/30 transition group">
                                    @if ($group->image)
                                        <img src="{{ asset('storage/' . $group->image) }}" alt="{{ $group->name }}"
                                            class="w-8 h-8 rounded-full object-cover border-2 border-purple-500 shadow-sm group-hover:scale-105 transition">
                                    @else
                                        <div
                                            class="w-8 h-8 rounded-full bg-purple-800 flex items-center justify-center text-white font-bold text-sm border-2 border-purple-500">
                                            {{ strtoupper(substr($group->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="flex flex-col">
                                        <!-- Nama/Title Group -->
                                        <span
                                            class="text-purple-400 text-sm font-semibold leading-tight group-hover:underline">
                                            {{ $group->title ?? $group->name }}
                                        </span>
                                        <span class="text-gray-400 text-xs">{{ number_format($group->members) }}
                                            members
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <div class="text-gray-500 text-xs">Belum join group.</div>
                            @endforelse
                        </div>
                    </div>
                    <!-- About Developer Button (pojok kiri bawah) -->
                    <div class="absolute bottom-4 left-0 w-full px-6">
                        <a href="{{ url('/about') }}"
                            class="w-full flex items-center justify-center gap-2 bg-[#1e1e2f] hover:bg-[#2a2a3f] text-white p-3 rounded-xl">
                            <i class="fa-solid fa-code"></i>
                            <span>About Developer</span>
                        </a>
                    </div>
                    
            </aside>

            <!-- Overlay (mobile only) -->
            <div x-show="sidebarOpen" class="fixed inset-0 bg-black/60 z-50 lg:hidden" @click="sidebarOpen = false"
                x-transition.opacity></div>

            <!-- Konten tengah (scrollable) -->
            <main class="bg-dark h-[calc(100vh-72px)] overflow-y-auto scrollbar-hidden px-2 py-4">
                @yield('content')
            </main>

            <!-- Sidebar kanan -->
            <aside
                class="hidden lg:block bg-dark border-l border-[#2a2a2a] p-6 space-y-8 h-[calc(100vh-72px)] overflow-hiddenx`x rounded-tr-2xl rounded-br-2xl shadow-xl flex flex-col items-center">
                {{-- Profile Card --}}
                @php
                    $profilePhoto = session('profile_photo')
                        ? asset('storage/' . session('profile_photo'))
                        : 'https://i.pravatar.cc/120';
                    $profileName = session('profile_name') ?? 'User';
                @endphp
                <div x-data="{ showPreview: false }"
                    class="bg-card rounded-2xl p-5 shadow flex flex-col items-center w-full mb-2">
                    <!-- Foto Profil Bulat -->
                    <div
                        class="w-24 h-24 rounded-full overflow-hidden border-4 border-purple-500 mb-2 shadow-lg mx-auto">
                        <img id="profilePhoto" src="{{ $profilePhoto }}" alt="Profile"
                            class="w-full h-full object-cover">
                    </div>
                    <h2 class="text-lg font-bold text-gray-100 text-center">{{ $profileName }}</h2>
                    <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full mt-1 mb-3">Developer</span>
                    <div class="flex items-center justify-center gap-4 mt-2">
                        <!-- Icon Edit Foto -->
                        <button @click="showPreview = true" class="p-2 rounded-full hover:bg-purple-900/40 transition"
                            title="Edit Foto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-6H3v6z" />
                            </svg>
                        </button>
                        <!-- Icon Logout -->
                        <button class="p-2 rounded-full hover:bg-purple-900/40 transition" title="Logout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                        </button>
                        <!-- Icon More -->
                        <button class="p-2 rounded-full hover:bg-purple-900/40 transition" title="More">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20">
                                <circle cx="4" cy="10" r="2" />
                                <circle cx="10" cy="10" r="2" />
                                <circle cx="16" cy="10" r="2" />
                            </svg>
                        </button>
                    </div>

                    <!-- Popup Edit Profil -->
                    <div x-show="showPreview" x-cloak
                        class="fixed inset-0 bg-black/60 flex items-center justify-center z-50" x-transition>
                        <div class="bg-card rounded-2xl p-6 flex flex-col items-center shadow-lg relative w-[400px]">
                            <!-- Tombol Close -->
                            <button @click="showPreview = false"
                                class="absolute top-3 right-3 text-gray-400 hover:text-white text-xl">&times;</button>

                            <form id="profileForm" method="POST" enctype="multipart/form-data"
                                action="{{ url('/profile/update') }}" class="w-full">
                                @csrf
                                <!-- Preview Foto -->
                                <label for="profileImageInput" class="cursor-pointer">
                                    <div
                                        class="w-32 h-32 rounded-full overflow-hidden border-4 border-purple-500 mb-4 flex items-center justify-center bg-[#2a2a2a] mx-auto">
                                        <img id="profilePreviewImage" src="{{ $profilePhoto }}" alt="Preview Foto"
                                            class="w-full h-full object-cover">
                                    </div>
                                </label>
                                <input type="file" name="photo" id="profileImageInput" accept="image/*"
                                    class="hidden" onchange="previewProfileFile(event)">

                                <!-- Input Nama -->
                                <div class="mb-3">
                                    <label class="block text-gray-300 text-sm mb-1">Nama</label>
                                    <input type="text" name="nama" value="{{ $profileName }}"
                                        class="w-full px-3 py-2 rounded bg-[#2a2a2a] text-white focus:ring-2 focus:ring-purple-500">
                                </div>
                                <!-- Tombol Simpan -->
                                <button type="submit"
                                    class="w-full px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Simpan</button>
                            </form>
                        </div>
                    </div>

                </div>

                {{-- Tags Section --}}
                <div class="bg-card rounded-2xl p-5 shadow w-full mb-2">
                    <h3 class="text-lg font-bold mb-3 text-gray-100">Trending Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $trendingTags = \App\Models\Tag::withCount('posts')
                                ->orderByDesc('posts_count')
                                ->limit(10)
                                ->get();
                        @endphp
                        @forelse($trendingTags as $tag)
                            <a href="{{ url('/tags/' . $tag->name) }}"
                                class="px-3 py-1 bg-purple-600 text-white text-sm rounded-full hover:bg-purple-700 transition">
                                #{{ $tag->name }}
                            </a>
                        @empty
                            <span class="text-gray-400 text-sm">Belum ada tag.</span>
                        @endforelse
                    </div>
                </div>

                {{-- Communities Section --}}
                {{-- <div class="bg-card rounded-2xl p-5 shadow w-full">
                    <h3 class="text-lg font-bold mb-3 text-gray-100">Your Communities</h3>
                    <div class="space-y-3">
                        @php
                            $joinedGroups = \App\Models\Group::whereIn('id', session('joined_groups', []))->get();
                        @endphp
                        @forelse($joinedGroups as $group)
                            <div
                                class="bg-card rounded-xl p-4 flex flex-col shadow border border-purple-800 hover:border-purple-600 transition">
                                <div class="flex items-center gap-3 mb-2">
                                    @if ($group->image)
                                        <img src="{{ asset('storage/' . $group->image) }}" alt="{{ $group->name }}"
                                            class="w-10 h-10 rounded-full object-cover border border-purple-500 shadow-sm">
                                    @else
                                        <div
                                            class="w-10 h-10 rounded-full bg-purple-800 flex items-center justify-center text-white font-bold text-lg">
                                            {{ strtoupper(substr($group->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="font-semibold text-gray-100 text-base">{{ $group->name }}</span>
                                </div>

                                <!-- Tambahkan judul group di atas member -->
                                <span class="text-gray-100 text-sm font-semibold mb-1 block">{{ $group->title ?? $group->name }}
                                </span>
                                <span class="text-gray-400 text-xs mb-1">{{ number_format($group->members) }}
                                    members</span>

                                @if ($group->description)
                                    <p class="text-xs text-gray-300 mb-2 leading-snug">
                                        {{ Str::limit($group->description, 80) }}
                                    </p>
                                @endif

                                <a href="{{ route('groups.show', $group->id) }}"
                                    class="text-purple-400 text-xs font-medium hover:underline">View Group</a>
                            </div>
                        @empty
                            <div class="text-gray-500 text-sm">Belum join group apapun.</div>
                        @endforelse
                    </div>
                </div> --}}
            </aside>
        </div>
    </div>


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Magnific Popup JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

    <!-- Inisialisasi -->
    <script>
        $(document).ready(function() {
            $('.popup-link').magnificPopup({
                type: 'image',
                closeOnContentClick: true,
                gallery: {
                    enabled: true
                }
            });
        });
    </script>

    {{-- magnific-popup --}}
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="{{ asset('assets/js/magnific.js') }}"></script>

    <script>
        function previewProfileFile(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('profilePreviewImage').src = reader.result;
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</body>

</html>
