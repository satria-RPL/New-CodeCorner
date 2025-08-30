@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto space-y-8">
        <h2 class="text-2xl font-bold mb-4 text-gray-200"> Groups</h2>


        <!-- Search & Create Group -->
        @php
            $search = request('search');
            $viewAll = request('view') === 'all';
        @endphp
        <div class="flex items-center gap-2 mt-4">
            <form method="GET" action="{{ route('groups.index') }}" class="relative flex-1 max-w-lg">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Group (nama/deskripsi)..."
                    class="w-full pl-10 pr-4 py-2 rounded-xl bg-gray-800/80 border border-gray-700 text-gray-200 placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:outline-none transition shadow-sm">
                <button type="submit" class="absolute left-3 top-2.5 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </button>
            </form>
            <a href="{{ route('groups.create') }}"
                class="flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg font-semibold shadow transition whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Group
            </a>
        </div>

        <!-- Section ALL -->
        <div class="mt-6" id="all-groups">
            <div class="flex items-center justify-between mb-6 border-b border-gray-700 pb-2">
                <div class="flex items-center gap-2">
                    <!-- Folder Icon -->
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7a2 2 0 012-2h3l2 3h9a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-100 tracking-wide">ALL Groups</h3>
                </div>
                <a href="{{ route('groups.index', ['view' => $viewAll ? null : 'all']) }}"
                    class="flex items-center text-purple-500 hover:text-purple-400 transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span class="font-medium">{{ $viewAll ? 'Collapse' : 'View All' }}</span>
                </a>
            </div>

            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $groupsToShow = $viewAll ? $groups : $groupsLimited;
                @endphp
                @forelse($groupsToShow as $group)
                    <div
                        class="bg-[#1f2430] rounded-xl shadow-lg p-5 w-full border border-gray-700/50 hover:border-purple-500/60 transition-all duration-300 hover:shadow-purple-900/40">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $group->image ? asset('storage/' . $group->image) : 'https://via.placeholder.com/80' }}"
                                    class="w-14 h-14 rounded-full object-cover border-2 border-purple-500 shadow-md"
                                    alt="Group">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-100 leading-tight">
                                        {{ $group->title }}
                                    </h3>
                                    <p class="text-sm text-gray-400 flex items-center gap-1">
                                        <!-- Users Icon -->
                                        <svg class="w-4 h-4 text-purple-400 inline-block" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h6v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ number_format($group->members) }} members
                                    </p>
                                </div>
                            </div>
                            @php
                                $joined = in_array($group->id, session('joined_groups', []));
                            @endphp
                            @if (!$joined)
                                <form action="{{ route('groups.join', $group->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-1 rounded-lg text-sm font-medium shadow-md transition">
                                        Join
                                    </button>
                                </form>
                            @else
                                <span class="text-green-400 font-semibold text-sm flex items-center gap-1">
                                    <!-- Checklist Icon (✔) konsisten di semua section -->
                                    <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Joined
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-300 mt-4 leading-relaxed">
                            {{ Str::limit($group->description, 120) }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-400 italic">Belum ada group.</p>
                @endforelse
            </div>
        </div>

        <!-- Section Pemrograman -->
        <div class="mt-10">
            <div class="flex items-center justify-between mb-6 border-b border-gray-700 pb-2">
                <div class="flex items-center gap-2">
                    <!-- Laptop Icon -->
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="12" rx="2" stroke-width="2" />
                        <path stroke-width="2" d="M2 17h20" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-100 tracking-wide">Pemrograman</h3>
                </div>
                <a href="#programming"
                    class="flex items-center text-purple-500 hover:text-purple-400 transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span class="font-medium">View All</span>
                </a>
            </div>
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($groupsPemrograman as $group)
                    <div
                        class="bg-[#1f2430] rounded-xl shadow-lg p-5 w-full border border-gray-700/50 hover:border-purple-500/60 transition-all duration-300 hover:shadow-purple-900/40">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $group->image ? asset('storage/' . $group->image) : 'https://via.placeholder.com/80' }}"
                                    class="w-14 h-14 rounded-full object-cover border-2 border-purple-500 shadow-md"
                                    alt="Group">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-100 leading-tight">
                                        {{ $group->title }}
                                    </h3>
                                    <p class="text-sm text-gray-400 flex items-center gap-1">
                                        <!-- Users Icon -->
                                        <svg class="w-4 h-4 text-purple-400 inline-block" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h6v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ number_format($group->members) }} members
                                    </p>
                                </div>
                            </div>
                            @php
                                $joined = in_array($group->id, session('joined_groups', []));
                            @endphp
                            @if (!$joined)
                                <form action="{{ route('groups.join', $group->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-1 rounded-lg text-sm font-medium shadow-md transition">
                                        Join
                                    </button>
                                </form>
                            @else
                                <span class="text-green-400 font-semibold text-sm flex items-center gap-1">
                                    <!-- Checklist Icon (✔) konsisten di semua section -->
                                    <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Joined
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-300 mt-4 leading-relaxed">
                            {{ Str::limit($group->description, 120) }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-400 italic">Belum ada group Pemrograman.</p>
                @endforelse
            </div>
        </div>


        <!-- Section Design -->
        <div class="mt-10">
            <div class="flex items-center justify-between mb-6 border-b border-gray-700 pb-2">
                <div class="flex items-center gap-2">
                    <!-- Palette Icon -->
                    <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke-width="2" />
                        <circle cx="8" cy="10" r="1" fill="currentColor" />
                        <circle cx="16" cy="10" r="1" fill="currentColor" />
                        <circle cx="12" cy="16" r="1" fill="currentColor" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-100 tracking-wide">Design</h3>
                </div>
                <a href="#design"
                    class="flex items-center text-purple-500 hover:text-purple-400 transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span class="font-medium">View All</span>
                </a>
            </div>
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($groupsDesign as $group)
                    <div
                        class="bg-[#1f2430] rounded-xl shadow-lg p-5 w-full border border-gray-700/50 hover:border-purple-500/60 transition-all duration-300 hover:shadow-purple-900/40">

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $group->image ? asset('storage/' . $group->image) : 'https://via.placeholder.com/80' }}"
                                    class="w-14 h-14 rounded-full object-cover border-2 border-purple-500 shadow-md"
                                    alt="Group">

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-100 leading-tight">{{ $group->title }}</h3>
                                    <p class="text-sm text-gray-400 flex items-center gap-1">
                                        <!-- Users Icon -->
                                        <svg class="w-4 h-4 text-purple-400 inline-block" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h6v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ number_format($group->members) }} members
                                    </p>
                                </div>
                            </div>

                            @php $joined = in_array($group->id, session('joined_groups', [])); @endphp
                            @if (!$joined)
                                <form action="{{ route('groups.join', $group->id) }}" method="POST">@csrf
                                    <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-1 rounded-lg text-sm font-medium shadow-md transition">
                                        Join
                                    </button>
                                </form>
                            @else
                                <span class="text-green-400 font-semibold text-sm flex items-center gap-1">
                                    <!-- Checklist Icon (✔) konsisten di semua section -->
                                    <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Joined
                                </span>
                            @endif
                        </div>

                        <p class="text-sm text-gray-300 mt-4 leading-relaxed">{{ Str::limit($group->description, 120) }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-400 italic">Belum ada group Design.</p>
                @endforelse
            </div>
        </div>

        <!-- Section OS -->
        <div class="mt-10">
            <div class="flex items-center justify-between mb-6 border-b border-gray-700 pb-2">
                <div class="flex items-center gap-2">
                    <!-- Desktop Icon -->
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="4" y="6" width="16" height="10" rx="2" stroke-width="2" />
                        <path stroke-width="2" d="M8 20h8" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-100 tracking-wide">Operating System</h3>
                </div>
                <a href="#os"
                    class="flex items-center text-purple-500 hover:text-purple-400 transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span class="font-medium">View All</span>
                </a>
            </div>
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($groupsOS as $group)
                    <div
                        class="bg-[#1f2430] rounded-xl shadow-lg p-5 w-full border border-gray-700/50 hover:border-purple-500/60 transition-all duration-300 hover:shadow-purple-900/40">

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $group->image ? asset('storage/' . $group->image) : 'https://via.placeholder.com/80' }}"
                                    class="w-14 h-14 rounded-full object-cover border-2 border-purple-500 shadow-md"
                                    alt="Group">

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-100 leading-tight">{{ $group->title }}</h3>
                                    <p class="text-sm text-gray-400 flex items-center gap-1">
                                        <!-- Users Icon -->
                                        <svg class="w-4 h-4 text-purple-400 inline-block" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h6v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ number_format($group->members) }} members
                                    </p>
                                </div>
                            </div>

                            @php $joined = in_array($group->id, session('joined_groups', [])); @endphp
                            @if (!$joined)
                                <form action="{{ route('groups.join', $group->id) }}" method="POST">@csrf
                                    <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-1 rounded-lg text-sm font-medium shadow-md transition">
                                        Join
                                    </button>
                                </form>
                            @else
                                <span class="text-green-400 font-semibold text-sm flex items-center gap-1">
                                    <!-- Checklist Icon (✔) konsisten di semua section -->
                                    <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Joined
                                </span>
                            @endif
                        </div>

                        <p class="text-sm text-gray-300 mt-4 leading-relaxed">{{ Str::limit($group->description, 120) }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-400 italic">Belum ada group OS.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
