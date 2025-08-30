@extends('layouts.app')

@section('content')
    <!-- Wrapper -->
    <div class="min-h-screen bg-gradient-to-b from-gray-950 via-gray-900 to-gray-950 py-10 px-4">
        <div class="max-w-2xl mx-auto space-y-6">

            <!-- Header Home -->
            <div class="text-center space-y-3 mb-10">
                <h1 class="text-3xl font-bold text-white tracking-tight">Home</h1>
                <p class="text-gray-400 text-sm">Selamat datang di komunitas. Bagikan ceritamu dan temukan inspirasi dari orang lain.</p>

                {{-- <!-- Search -->
                <div class="flex justify-center mt-4">
                    <div class="relative w-full max-w-md">
                        <input type="text" placeholder="Cari postingan..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl bg-gray-800/80 border border-gray-700 text-gray-200 placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:outline-none transition">
                        <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>
                </div> --}}
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-800"></div>

            <!-- List Postingan -->
            @foreach ($posts as $post)
                @if (empty($post->group_id))
                    <!-- Card Postingan Biasa -->
                    <div
                        class="bg-gray-900/90 backdrop-blur-md rounded-2xl p-6 shadow-lg border border-gray-800 hover:shadow-2xl hover:-translate-y-1 transition duration-300">
                        
                        <!-- Header -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ \App\Http\Controllers\PostController::getProfilePhoto($post->author ?? 'Unknown User') }}"
                                    class="w-12 h-12 object-cover rounded-full border-2 border-purple-500 shadow"
                                    alt="Avatar">
                                <div>
                                    <h3 class="text-white font-semibold text-base flex items-center gap-1">
                                        {{ $post->author ?? 'Unknown User' }}
                                    </h3>
                                    <p class="text-gray-400 text-xs">
                                        Posted {{ $post->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <!-- Titik 3 + Delete -->
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open"
                                    class="text-gray-400 hover:text-gray-200 transition transform hover:scale-110">
                                    &#x2022;&#x2022;&#x2022;
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    class="absolute right-0 mt-2 bg-gray-800/95 rounded-lg shadow-lg z-10 w-32 border border-gray-700"
                                    x-transition>
                                    <form action="/posts/{{ $post->id }}/delete" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin akan menghapus postingan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-red-500 hover:bg-red-500/10 hover:text-red-400 rounded-md">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="mt-4 text-gray-200 leading-relaxed prose prose-invert max-w-none">
                            <p>{!! $post->content !!}</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-between items-center mt-5 text-gray-400 text-sm pt-3 border-t border-gray-800">
                            <div class="flex items-center space-x-6">
                                <!-- Like -->
                                @php
                                    $liked = $post->likedBy(auth()->id());
                                @endphp
                                <form action="/posts/{{ $post->id }}/like" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center gap-1 {{ $liked ? 'text-pink-500' : 'text-gray-400 hover:text-pink-400' }} transition">
                                        <svg class="w-5 h-5" fill="{{ $liked ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.682l1.318-1.364a4.5 4.5 0 116.364 6.364L12 20.682l-7.682-7.682a4.5 4.5 0 010-6.364z" />
                                        </svg>
                                        <span>{{ $post->likes()->count() }}</span>
                                    </button>
                                </form>

                                <!-- Comment -->
                                <div x-data="{ showComment: false }" class="flex items-center">
                                    <button @click="showComment = true"
                                        class="flex items-center hover:text-blue-400 transition">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4.39-1.03L3 20l1.03-4.39A8.96 8.96 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        <span>{{ $post->comments()->count() }}</span>
                                    </button>

                                    <!-- Modal Komentar -->
                                    <div x-show="showComment"
                                        x-transition:enter="transition ease-out duration-300"
                                        x-transition:enter-start="opacity-0 scale-90"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-200"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-90"
                                        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/60"
                                        @click.self="showComment = false">
                                        <div class="bg-gray-900/95 p-6 rounded-2xl w-[500px] max-w-full h-[80vh] flex flex-col shadow-2xl border border-gray-800 relative animate__animated animate__fadeInDown">
                                            <h2 class="text-white font-semibold mb-4 text-lg flex items-center gap-2">
                                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h6v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                                </svg>
                                                Komentar
                                            </h2>
                                            <!-- List Komentar -->
                                            <div class="flex-1 overflow-y-auto pr-2 custom-scroll">
                                                @forelse ($post->comments as $comment)
                                                    <div class="flex items-start gap-3 mb-4 p-2 rounded-lg hover:bg-gray-800/70 transition">
                                                        <img src="{{ asset('images/default-avatar.png') }}"
                                                            class="w-9 h-9 rounded-full object-cover border border-gray-700 shadow">
                                                        <div>
                                                            <span class="text-purple-400 font-semibold">{{ $comment->author }}</span>
                                                            <span class="text-xs text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                                            <div class="text-gray-200 text-sm mt-1">{{ $comment->content }}</div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="text-xs text-gray-500">Belum ada komentar.</div>
                                                @endforelse
                                            </div>
                                            <!-- Input Komentar -->
                                            <form action="/comments" method="POST" class="flex gap-2 mt-4">
                                                @csrf
                                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                                <input type="text" name="content" required
                                                    class="flex-1 bg-gray-800/70 text-sm rounded px-3 py-2 text-gray-200 border border-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                                    placeholder="Tambahkan komentar...">
                                                <button type="submit"
                                                    class="bg-blue-600 hover:bg-blue-500 text-white text-sm px-4 py-2 rounded transition">Kirim</button>
                                            </form>
                                            <button type="button" @click="showComment = false"
                                                class="absolute top-4 right-4 text-gray-400 hover:text-white text-lg transition">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Save -->
                            @php
                                $saved = in_array($post->id, session('saved_posts', []));
                            @endphp
                            <form action="/posts/{{ $post->id }}/save" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="flex items-center {{ $saved ? 'text-yellow-400' : 'text-gray-400 hover:text-yellow-400' }} transition">
                                    <svg class="w-5 h-5" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 5v14l7-7 7 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Script ContentEditable (tetap sama) -->
    <script>
        const editable = document.getElementById('contentEditable');
        const hidden = document.getElementById('contentHidden');
        const uploadUrl = "{{ route('upload.image') }}";

        function insertHtmlAtCursor(html) {
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0) {
                editable.insertAdjacentHTML('beforeend', html);
                return;
            }
            const range = sel.getRangeAt(0);
            range.deleteContents();
            const temp = document.createElement('div');
            temp.innerHTML = html;
            const frag = document.createDocumentFragment();
            let node, lastNode;
            while ((node = temp.firstChild)) {
                lastNode = frag.appendChild(node);
            }
            range.insertNode(frag);
            if (lastNode) {
                range.setStartAfter(lastNode);
                range.collapse(true);
                sel.removeAllRanges();
                sel.addRange(range);
            }
        }

        editable?.addEventListener('paste', function(e) {
            const cd = e.clipboardData || e.originalEvent?.clipboardData;
            if (!cd) return;
            const items = cd.items || [];
            let hasImage = false;
            for (const it of items) {
                if (it.kind === 'file' && it.type.startsWith('image/')) {
                    hasImage = true;
                    const file = it.getAsFile();
                    const fd = new FormData();
                    fd.append('image', file);
                    fd.append('_token', '{{ csrf_token() }}');
                    fetch(uploadUrl, {
                            method: 'POST',
                            body: fd
                        })
                        .then(r => r.json())
                        .then(({
                            url
                        }) => {
                            insertHtmlAtCursor(
                                `<img src="${url}" class="max-w-full h-auto rounded mt-2">`);
                        })
                        .catch(console.error);
                }
            }
            if (hasImage) e.preventDefault();
        });

        document.getElementById('postForm')?.addEventListener('submit', function() {
            hidden.value = editable.innerHTML.trim();
        });
    </script>

    <style>
        /* Custom Scrollbar for Comment List */
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 6px;
        }

        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #666;
        }
    </style>
@endsection
