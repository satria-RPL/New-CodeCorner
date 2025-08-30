{{-- CREATE GROUP FORM --}}
@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-[#181c24] rounded-2xl p-6 shadow-md text-gray-200 relative">
    <!-- Tombol Close -->
    <a href="{{ route('groups.index') }}" 
       class="absolute top-3 right-3 text-gray-400 hover:text-white text-xl">
        ✖
    </a>

    <h2 class="text-xl font-bold mb-4">Create Group</h2>

    <form action="{{ route('groups.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Preview Image --}}
        <div class="flex justify-center mb-4">
            <label for="image" class="cursor-pointer">
                <div class="w-24 h-24 rounded-full bg-[#2a2a2a] flex items-center justify-center overflow-hidden">
                    <img id="previewImage" src="https://via.placeholder.com/100" alt="Preview"
                        class="w-full h-full object-cover">
                </div>
            </label>
        </div>
        <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="previewFile(event)">

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Judul Group</label>
            <input type="text" name="title" required
                class="w-full p-2 rounded-lg bg-[#1a1a1a] border border-[#2a2a2a] focus:ring-2 focus:ring-purple-600">
        </div>

        {{-- Kategori --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kategori</label>
            <select name="category" required
                class="w-full p-2 rounded-lg bg-[#1a1a1a] border border-[#2a2a2a] focus:ring-2 focus:ring-purple-600 text-gray-200">
                <option value="Pemrograman">💻 Pemrograman</option>
                <option value="Design">🎨 Design</option>
                <option value="Operating Sistem">🖥️ Operating Sistem</option>
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Deskripsi Group</label>
            <textarea name="description" rows="3" required
                class="w-full p-2 rounded-lg bg-[#1a1a1a] border border-[#2a2a2a] focus:ring-2 focus:ring-purple-600"></textarea>
        </div>

        <button type="submit"
            class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-semibold">
            Create
        </button>
    </form>
</div>

<script>
    function previewFile(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('previewImage').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection