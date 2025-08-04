<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;

use App\Http\Controllers\LoginController;
// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Redirect homepage to login
Route::get('/', fn() => redirect()->route('login'));

Route::prefix('teacher')->name('teacher.')->group(function() {
    Route::get('/teacher_dashboard', [TeacherController::class, 'teacher_dashboard'])->name('teacher_dashboard');
    Route::get('/teacher/teacher_information', [TeacherController::class, 'teacher_information'])->name('teacher_information');
    Route::get('/teacher/teacher_edit_profile', [TeacherController::class, 'teacher_edit_profile'])->name('teacher_edit_profile');
    Route::put('/update-profile', [TeacherController::class, 'updateProfile'])->name('update-profile');
});
Route::prefix('student')->name('student.')->group(function() {
    Route::get('/student/student_dashboard', [StudentController::class, 'dashboard'])->name('student_dashboard');
});
Route::get('/teacher/teacher_edit_profile', [TeacherController::class, 'editProfile'])->name('teacher.teacher_edit_profile');
Route::put('/teacher/update-profile', [TeacherController::class, 'updateProfile'])->name('teacher.update-profile');

Route::get('/districts', function(Request $request) {
    return District::where('province_id', $request->province_id)->get();
});

Route::get('/communes', function(Request $request) {
    return Commune::where('district_id', $request->district_id)->get();
});

Route::get('/villages', function(Request $request) {
    return Village::where('commune_id', $request->commune_id)->get();
});

Route::prefix('teacher')->group(function() {
    // Edit Profile (GET)
    Route::get('/edit-profile', [TeacherController::class, 'editProfile'])
         ->name('teacher.edit_profile');
         
    // Update Profile (POST/PUT)
    Route::post('/update-profile', [TeacherController::class, 'updateProfile'])
         ->name('teacher.update_profile');
});