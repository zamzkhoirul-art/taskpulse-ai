<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PrioritasController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('register.show')->middleware('guest');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.attempt');
    Route::post('/register', [AuthController::class, 'store'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/tugas', function () {
        return view('tugas.index');
    })->name('tugas.index');

    Route::get('/tugas/detail', function () {
        return view('tugas.detail');
    })->name('tugas.detail');

    Route::get('/tugas/kerja', function () {
        return view('tugas.work');
    })->name('tugas.kerja');

    // Route untuk Prioritas AI
    Route::get('/prioritas-ai', function () {
        return view('prioritas.index');
    })->name('prioritas.index');

    // AI Study Planner: susun rencana belajar dari daftar tugas via LLM
    Route::post('/prioritas-ai/analisis', [PrioritasController::class, 'analisis'])->name('prioritas.analisis');

    // Route untuk Analisis Tugas
    Route::get('/analisis-tugas', function () {
        return view('analisis.index');
    })->name('analisis.index');

    // Route untuk Kalender Deadline
    Route::get('/kalender', function () {
        return view('kalender.index');
    })->name('kalender.index');

    // Route untuk Chatbot AI
    Route::get('/chatbot', function () {
        return view('chatbot.index');
    })->name('chatbot.index');

    // Asisten belajar: balas percakapan mahasiswa via LLM
    Route::post('/chatbot/balas', [ChatbotController::class, 'balas'])->name('chatbot.balas');

    // Route untuk Pengaturan
    Route::get('/pengaturan', function () {
        return view('pengaturan.index');
    })->name('pengaturan.index');

    // Route untuk Kelola Tugas (dosen & admin)
    Route::get('/kelola-tugas', function () {
        return view('admin.tasks', [
            'currentUser' => auth()->user(),
            'mahasiswaList' => User::where('jabatan', 'mahasiswa')->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    })->middleware('can:manage-tasks')->name('tugas.kelola');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/dashboard', [AdminUserController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
