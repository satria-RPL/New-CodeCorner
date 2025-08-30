@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="/posts" method="POST" class="bg-card rounded-2xl shadow-md p-6 space-y-4 transition" id="postForm">
            @csrf

            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1">Judul</label>
                <input type="text" name="title" placeholder="Masukkan judul posting..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-700
                       bg-[#1a1a1a] text-gray-200
                       focus:outline-none focus:ring-2 focus:ring-purple-600 transition">
            </div>

            <!-- Author -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1">Nama (opsional)</label>
                <input type="text" name="author" placeholder="Nama penulis..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-700
                       bg-[#1a1a1a] text-gray-200
                       focus:outline-none focus:ring-2 focus:ring-purple-600 transition">
            </div>

            <!-- Content Editable -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1">Konten</label>
                <div id="contentEditable" contenteditable="true"
                    class="w-full px-4 py-3 rounded-lg border border-gray-700
                       bg-[#1a1a1a] text-gray-200
                       min-h-[120px] focus:outline-none focus:ring-2 focus:ring-purple-600 transition"
                    placeholder="Tulis sesuatu (bisa paste gambar langsung)..."></div>
                <input type="hidden" name="content" id="contentHidden">
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md
                       transition transform hover:scale-105 active:scale-95">
                    Post
                </button>
            </div>
        </form>
    </div>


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

        editable.addEventListener('paste', function(e) {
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
                            insertHtmlAtCursor(`<img src="${url}" class="max-w-full h-auto rounded mt-2">`);
                        })
                        .catch(console.error);
                }
            }
            if (hasImage) e.preventDefault();
        });

        document.getElementById('postForm').addEventListener('submit', function() {
            hidden.value = editable.innerHTML.trim();
        });
    </script>
@endsection
