<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Tambahkan impor untuk Paginator
use Illuminate\Pagination\Paginator; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Hanya tambahkan ini jika Laravel tidak mendaftarkan package secara otomatis
        // $this->app->register(\Spatie\Permission\PermissionServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Menggunakan Bootstrap untuk styling Paginasi (agar tampilan Blade bagus)
        Paginator::useBootstrapFive(); 

        // Anda tidak perlu menambahkan logic Spatie di sini karena sudah otomatis.
        // Cukup pastikan vendor Anda bersih (Langkah 2).
    }
}