@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4 pt-1 flex flex-col h-[calc(100vh-80px)]">
        <!-- Foto Profil Bulat & Info Group -->
        <div class="flex items-center gap-5 mb-3 mt-0">
            <img src="{{ $group->image ? asset('storage/' . $group->image) : 'https://via.placeholder.com/150' }}"
                alt="Group Profile" class="w-16 h-16 rounded-full shadow-md border-4 border-purple-400 object-cover">
            <div>
                <h2 class="text-xl font-bold text-gray-100">{{ $group->title ?? $group->name }}</h2>
                <div class="flex space-x-4 mt-1 text-gray-400 text-sm">
                    <span><strong>{{ number_format($group->members) }}</strong> Member</span>
                    <span><strong>{{ $posts->count() }}</strong> Post</span>
                </div>
            </div>
        </div>

        <!-- Info tambahan -->
        <p class="mb-2 text-xs text-gray-400">
            Sama-sama mengikuti <span class="font-medium">UI Team</span> dan 12 lainnya
        </p>

        <!-- Menu Tab -->
        <div class="w-full border-b border-gray-700 mb-3">
            <nav class="flex justify-center space-x-8">
                <a href="#chat" id="tab-chat"
                    class="pb-2 text-gray-300 hover:text-blue-400 border-b-2 border-blue-400">Chat</a>
                <a href="#media"
                    class="pb-2 text-gray-300 hover:text-blue-400 border-b-2 border-transparent hover:border-blue-400">Media</a>
                <a href="#favorite"
                    class="pb-2 text-gray-300 hover:text-blue-400 border-b-2 border-transparent hover:border-blue-400">Favorite</a>
            </nav>
        </div>

        <!-- Tab Content -->
        <div id="tab-content-chat" class="relative flex-1 flex flex-col">
            <!-- Kolom chat scrollable -->
            <div id="chat-messages" class="flex-1 overflow-y-auto pr-1 space-y-6 pb-4">
                @php
                    $lastDate = null;
                    $sortedPosts = $posts->sortBy('created_at');
                @endphp

                @foreach ($sortedPosts as $post)
                    @php
                        $postDate = \Carbon\Carbon::parse($post->created_at)->format('Y-m-d');
                        $today = now()->format('Y-m-d');
                        $yesterday = now()->subDay()->format('Y-m-d');

                        if ($postDate == $today) {
                            $label = 'Hari ini';
                        } elseif ($postDate == $yesterday) {
                            $label = 'Kemarin';
                        } else {
                            $label = \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y');
                        }
                    @endphp

                    @if ($lastDate !== $postDate)
                        <div class="text-center text-gray-400 text-xs my-2">
                            {{ $label }}
                        </div>
                        @php $lastDate = $postDate; @endphp
                    @endif

                    <div class="flex items-start gap-3 mb-4">
                        <img src="{{ $post->author && $post->author->profile_photo ? asset('storage/' . $post->author->profile_photo) : 'https://i.pravatar.cc/40' }}"
                            alt="User Avatar"
                            class="w-10 h-10 rounded-full shadow-md object-cover flex-shrink-0">
                        <div class="flex flex-col">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-purple-400">
                                    {{ $post->author ? $post->author->name : 'User' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ $post->created_at->format('H:i') }}
                                </span>
                            </div>
                            <div class="bg-gray-800 text-gray-100 px-4 py-2 rounded-2xl mt-1 shadow-sm max-w-[70%]">
                                <div class="text-sm break-words">{{ $post->message }}</div>
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}"
                                        class="mt-2 max-w-[200px] rounded-lg shadow-md">
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Input Pesan -->
            <div class="sticky bottom-0 left-0 w-full bg-dark pt-2 pb-4 z-10 flex flex-col">
                <!-- Preview muncul DI ATAS form input -->
                <div id="file-preview" class="hidden w-full flex justify-center items-center px-4 pb-2">
                    <img id="preview-image" class="w-[120px] h-[120px] aspect-square rounded-lg shadow-md object-cover" />
                </div>
                <form id="chat-form" action="{{ route('groups.chat.store', $group->id) }}" method="POST"
                    enctype="multipart/form-data"
                    class="flex items-center bg-gray-900 rounded-full px-4 py-2 shadow-lg w-full border border-gray-700 relative">
                    @csrf
                    <input type="hidden" name="group_id" value="{{ $group->id }}">
                    <input type="hidden" name="author_id" value="{{ auth()->id() }}">

                    <!-- Mic -->
                    <button type="button"
                        class="text-gray-400 hover:text-blue-400 transition-colors duration-200 focus:outline-none mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14a3 3 0 003-3V5a3 3 0 00-6 0v6a3 3 0 003 3zm0 0v4m0 0h4m-4 0H8" />
                        </svg>
                    </button>

                    <!-- Konten Editable -->
                    <div id="chat-editable" contenteditable="true"
                        class="flex-1 bg-transparent border-0 focus:ring-0 text-gray-200 placeholder-gray-500 text-sm h-10 px-2 min-h-[40px] outline-none"
                        style="resize:none;" placeholder="Tulis pesan..."></div>
                    <input type="hidden" name="message" id="chat-message">

                    <!-- Emoji -->
                    <button type="button" id="emoji-btn"
                        class="ml-2 text-gray-400 hover:text-yellow-400 transition-colors duration-200 focus:outline-none relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 9h.01M15 9h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>

                    <!-- Tambah File -->
                    <label
                        class="ml-2 text-gray-400 hover:text-green-400 transition-colors duration-200 cursor-pointer focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <input type="file" name="image" class="hidden" id="file-input">
                    </label>

                    <!-- Kirim -->
                    <button type="submit"
                        class="ml-3 bg-blue-500 hover:bg-blue-600 active:scale-95 transform transition px-4 py-2 rounded-full text-white text-sm font-medium shadow-md">
                        Kirim
                    </button>

                    <!-- Emoji Picker -->
                    <div id="emoji-picker"
                        class="hidden absolute bottom-12 right-24 bg-gray-800 border border-gray-700 rounded-lg p-3 shadow-lg grid grid-cols-5 gap-2 max-h-40 overflow-y-auto">
                        <span class="emoji cursor-pointer text-xl">😀</span>
                        <span class="emoji cursor-pointer text-xl">😂</span>
                        <span class="emoji cursor-pointer text-xl">😍</span>
                        <span class="emoji cursor-pointer text-xl">🔥</span>
                        <span class="emoji cursor-pointer text-xl">👍</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const fileInput = document.getElementById('file-input');
        const filePreview = document.getElementById('file-preview');
        const previewImage = document.getElementById('preview-image');
        const editable = document.getElementById('chat-editable');
        const chatForm = document.getElementById('chat-form');
        const chatMessage = document.getElementById('chat-message');

        function showPreview(src) {
            previewImage.src = src;
            filePreview.classList.remove('hidden');
        }

        // Preview image sebelum kirim
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    showPreview(e.target.result);
                };
                reader.readAsDataURL(file);
            } else {
                filePreview.classList.add('hidden');
                previewImage.src = "";
            }
        });

        // Simpan isi chat ke hidden input sebelum submit
        chatForm.addEventListener('submit', function(e) {
            chatMessage.value = editable.innerText.trim();
        });

        // Paste image langsung ke chat
        editable.addEventListener('paste', function(e) {
            const cd = e.clipboardData || e.originalEvent?.clipboardData;
            if (!cd) return;
            const items = cd.items || [];
            for (const it of items) {
                if (it.kind === 'file' && it.type.startsWith('image/')) {
                    const file = it.getAsFile();
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        showPreview(ev.target.result);
                    };
                    reader.readAsDataURL(file);
                    e.preventDefault();
                }
            }
        });
    </script>
@endpush
