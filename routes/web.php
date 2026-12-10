<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PublicRegistrationController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIK (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// UAS 15 - Registrasi Visitor ke Course (form publik)
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('registration.store');
Route::redirect('/pendaftaran', '/daftar');

// Dipakai Ajax di form pendaftaran (cek sisa kursi) - tidak membuka data pribadi.
Route::get('/courses/{course}/availability', function (Course $course) {
    $remaining = max($course->quota - $course->enrollments()->count(), 0);

    return response()->json([
        'id' => $course->id,
        'code' => $course->code,
        'name' => $course->name,
        'quota' => $course->quota,
        'status' => $course->status,
        'course' => $course->name,
        'remaining' => $remaining,
    ]);
})->name('courses.availability');

/*
|--------------------------------------------------------------------------
| AUTENTIKASI (UAS sebelumnya)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'email'])
    ->middleware('throttle:6,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');

/*
|--------------------------------------------------------------------------
| STAF: ADMIN + OPERATOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN - tulis/ubah/hapus data master
| (didaftarkan SEBELUM grup staf agar /courses/create tidak tertangkap /courses/{course})
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['index', 'show']);
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    // UAS 16 - Audit Log aktivitas staf (khusus Admin)
    // Kelola Akun Staf (Admin & Operator)
    Route::resource('staff', StaffController::class)->parameters(['staff' => 'user'])->except(['show']);

    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN + OPERATOR - lihat data & input enrollment & kelola foto participant
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('courses', CourseController::class)->only(['index', 'show']);

    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

    Route::resource('participants', ParticipantController::class)->only(['index', 'show', 'edit', 'update']);
});
