<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\EventController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🏠 Halaman utama (home)
Route::get('/', function () {
    if (Auth::check()) {
        // Jika user login dan role-nya admin → redirect ke dashboard
        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
    }
    // Kalau bukan admin atau belum login → tampilkan halaman home
    return view('home');
})->name('home');

// 📅 Halaman Event
Route::get('/event', [EventController::class, 'index'])->name('event.index');

// 🧭 Dashboard (khusus untuk pengguna yang sudah login & verified)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 👤 Routes profil (auth)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔐 Route bawaan Laravel Breeze / Jetstream
require __DIR__.'/auth.php';

// 📌 Detail Event
Route::get('/detail-event', function () {
    return view('detailevent'); // resources/views/detailevent.blade.php
})->name('detailevent');

// 📌 Bidang 1
Route::get('/bidang1', [DivisiController::class, 'bidang1'])->name('bidang1');

// 🧭 Halaman statis tambahan
Route::view('/strukturkepengurusan', 'strukturkepengurusan')->name('strukturkepengurusan');
Route::view('/pemilu', 'pemilu')->name('pemilu');
Route::view('/bidang1', 'bidang1')->name('bidang1');

// 📌 Halaman utama Pemilu
Route::view('/pemilu', 'pemilu')->name('pemilu');

// 📌 Halaman informasi Pemilu
Route::view('/informasipemilu', 'informasipemilu')->name('pemilu.informasi');

// 📌 Halaman Voting
Route::view('/voting', 'voting')->name('pemilu.voting');

// 📌 Halaman Hasil Voting
Route::view('/hasilvoting', 'hasilvoting')->name('pemilu.hasil');

// 📌 Halaman Voting langsung
Route::get('/pemilu/voting', function () {
    return view('voting'); // resources/views/voting.blade.php
})->name('voting');
