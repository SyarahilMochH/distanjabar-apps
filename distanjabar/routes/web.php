<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AgriculturalController;

Route::get('/', function () {
    $carouselItems = [
        ['image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&q=80&w=1920', 'title' => 'Pertanian Modern Jawa Barat', 'description' => 'Mewujudkan ketahanan pangan melalui inovasi teknologi pertanian cerdas.'],
        ['image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=1920', 'title' => 'Kesejahteraan Petani', 'description' => 'Mendukung produktivitas dengan persebaran penyuluh dan distribusi pupuk yang optimal.'],
        ['image' => 'https://images.unsplash.com/photo-1530507629858-e4977d30e9e0?auto=format&fit=crop&q=80&w=1920', 'title' => 'Infrastruktur Berkelanjutan', 'description' => 'Pembangunan sistem irigasi terpadu di 27 Kabupaten/Kota Jawa Barat.'],
    ];
    
    $features = [
        ['title' => 'Peta Interaktif', 'description' => 'Visualisasi spasial persebaran komoditas, penyuluh, dan irigasi.', 'icon' => 'bi-map', 'color' => 'success'],
        ['title' => 'Statistik Real-time', 'description' => 'Monitoring produksi pangan harian yang terintegrasi secara langsung.', 'icon' => 'bi-bar-chart', 'color' => 'primary'],
        ['title' => 'SSO Integration', 'description' => 'Akses seluruh layanan portal ekosistem pertanian dalam satu akun.', 'icon' => 'bi-shield-lock', 'color' => 'warning'],
    ];

    return view('welcome', compact('carouselItems', 'features'));
});

Route::get('/about', function () {
    $title = "Tentang Dinas Pertanian Provinsi Jawa Barat";
    $mission = [
        "Meningkatkan kualitas produksi pertanian dan ketahanan pangan.",
        "Mewujudkan kesejahteraan petani secara menyeluruh.",
        "Mendorong pemanfaatan inovasi dan teknologi pertanian cerdas.",
        "Membangun infrastruktur pertanian yang ramah lingkungan dan berkelanjutan."
    ];
    return view('about', compact('title', 'mission'));
});

Route::get('/dashboard', [AgriculturalController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AgriculturalController::class, 'admin'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
