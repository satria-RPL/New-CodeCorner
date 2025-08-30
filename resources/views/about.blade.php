@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <!-- Title -->
    <h2 class="text-4xl font-extrabold text-purple-400 mb-4 text-center">About Developer</h2>
    <p class="text-gray-400 text-center max-w-3xl mx-auto mb-12 leading-relaxed">
        Website ini dibuat oleh tim <span class="text-purple-400 font-semibold">CodeCorner</span> 
        untuk komunitas belajar dan berbagi seputar teknologi, desain, dan pemrograman. 
        Kami berkomitmen menghadirkan fitur-fitur terbaik untuk mendukung komunitas digital Indonesia.
    </p>

    <!-- Team Section -->
    <h3 class="text-2xl font-bold text-gray-200 mb-8 text-center">Our Team</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
        <!-- Card Satria -->
        <div 
            class="bg-[#181a20] rounded-2xl shadow-lg p-6 text-center border border-purple-700 hover:scale-105 transform transition duration-300 hover:shadow-purple-500/20"
        >
            <img src="{{ asset('assets/image/satria.jpg') }}" alt="Satria" 
                class="w-24 h-24 mx-auto rounded-full mb-4 ring-4 ring-purple-600 shadow-lg object-cover">
            <h3 class="font-bold text-lg text-purple-400">Satria</h3>
            <p class="text-sm text-gray-400">Programmer</p>
            <p class="mt-3 text-gray-300 text-sm leading-relaxed">
                Nunc vulputate libero et velit interdum, ac aliquet odio mattis.
            </p>
            <div class="flex justify-center gap-4 mt-5 text-gray-400 text-xl">
                {{-- <a href="#" class="hover:text-purple-400 transition" title="WhatsApp">
                    <img src="{{ asset('assets/image/whattsapp.png') }}" alt="WhatsApp" class="w-6 h-6 inline">
                </a> --}}
                <a href="https://www.instagram.com/satyacenn?igsh=MXExZnA3aDdsMXI0aw==" class="hover:text-purple-400 transition" title="Instagram">
                    <img src="{{ asset('assets/image/instagram.png') }}" alt="Instagram" class="w-6 h-6 inline">
                </a>
                {{-- <a href="#" class="hover:text-purple-400 transition" title="TikTok">
                    <img src="{{ asset('assets/image/tiktok.png') }}" alt="TikTok" class="w-6 h-6 inline">
                </a> --}}
                <a href="#" class="hover:text-purple-400 transition" title="GitHub">
                    <img src="{{ asset('assets/image/github.png') }}" alt="GitHub" class="w-6 h-6 inline">
                </a>
            </div>
        </div>

        <!-- Card Nayaka -->
        <div 
            class="bg-[#181a20] rounded-2xl shadow-lg p-6 text-center border border-purple-700 hover:scale-105 transform transition duration-300 hover:shadow-purple-500/20"
        >
            <img src="{{ asset('assets/image/nayaka.jpg') }}" alt="Nayaka" 
                class="w-24 h-24 mx-auto rounded-full mb-4 ring-4 ring-purple-600 shadow-lg object-cover">
            <h3 class="font-bold text-lg text-purple-400">Nayaka</h3>
            <p class="text-sm text-gray-400">Designer</p>
            <p class="mt-3 text-gray-300 text-sm leading-relaxed">
                Nunc vulputate libero et velit interdum, ac aliquet odio mattis.
            </p>
            <div class="flex justify-center gap-4 mt-5 text-gray-400 text-xl">
                {{-- <a href="" class="hover:text-purple-400 transition" title="WhatsApp">
                    <img src="{{ asset('assets/image/whattsapp.png') }}" alt="WhatsApp" class="w-6 h-6 inline">
                </a> --}}
                <a href="https://www.instagram.com/nakamuenoz?igsh=aHl4c3RpeHlhbW5s" class="hover:text-purple-400 transition" title="Instagram">
                    <img src="{{ asset('assets/image/instagram.png') }}" alt="Instagram" class="w-6 h-6 inline">
                </a>
                {{-- <a href="#" class="hover:text-purple-400 transition" title="TikTok">
                    <img src="{{ asset('assets/image/tiktok.png') }}" alt="TikTok" class="w-6 h-6 inline">
                </a> --}}
                <a href="https://github.com/y6nkaaa" class="hover:text-purple-400 transition" title="GitHub">
                    <img src="{{ asset('assets/image/github.png') }}" alt="GitHub" class="w-6 h-6 inline">
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
