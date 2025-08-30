<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Tag;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Kirim data HANYA ke layout 'layouts.app' (yang dipakai semua halaman)
        View::composer('layouts.app', function ($view) {
            $sidebarTags = Tag::withCount('posts')
                ->orderByDesc('posts_count')
                ->take(12)
                ->get();

            $view->with('sidebarTags', $sidebarTags);
        });

        view()->composer('*', function ($view) {
            if (!session()->has('profile_photo')) {
                // Ambil 1 gambar random dari pravatar, simpan di session
                $random = rand(1, 70);
                session(['profile_photo' => "https://i.pravatar.cc/120?img=$random"]);
            }
            session(['profile_name' => 'Satria']);
        });
    }
}
