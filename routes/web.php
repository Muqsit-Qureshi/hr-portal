<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HrAuthController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\studentAuthController;
use App\Http\Controllers\studentController;
use App\Http\Controllers\InternshipController;

Route::get('/', function () {
    return view('home');
});
Route::get('/login', function () {
    return redirect('/'); // or show a common login page
})->name('login');
Route::prefix('hr')->group(function () {
    Route::post('/register', [HrAuthController::class, 'register'])->name('hr.register');
    Route::post('/login', [HrAuthController::class, 'login'])->name('hr.login');
    Route::post('/logout', [HrAuthController::class, 'logout'])->name('hr.logout');
});

Route::get('/hr/dashboard', [HrController::class, 'dashboard'])
    ->middleware('auth:hr')->name('hr.dashboard');
    
Route::get('/hr/profile', [HrController::class, 'hrprofile'])
    ->middleware('auth:hr')->name('hr.profile');    
        
Route::get('edit/hr/profile', [HrController::class, 'Edithrprofile'])
    ->middleware('auth:hr')->name('Edithr.profile'); 

Route::put('/hr/profile/update', [HrController::class, 'updateProfile'])
     ->middleware('auth:hr')->name('hr.updateProfile');

    Route::prefix('hr')->middleware('auth:hr')->group(function () {
    Route::get('/applications/{id}', [HrController::class, 'getApplication'])->name('hr.application.show');
    Route::get('/applications/{id}/status', [HrController::class, 'getStatus'])->name('hr.application.getStatus');
    Route::post('/applications/{id}/status', [HrController::class, 'updateStatus'])->name('hr.application.updateStatus');
    Route::get('/applications/{id}/resume', [HrController::class, 'downloadResume'])->name('hr.application.download');
});
// students

Route::prefix('student')->group(function () {
    Route::post('/register', [studentAuthController::class, 'register'])->name('student.register');
    Route::post('/login', [studentAuthController::class, 'login'])->name('student.login');
    Route::post('/logout', [studentAuthController::class, 'logout'])->name('student.logout');
});

Route::get('/student/dashboard', [studentController::class, 'dashboard'])
    ->middleware('auth:student')->name('student.dashboard'); 
 Route::get('/student/profile', [studentController::class, 'studentprofile'])
       ->middleware('auth:student')->name('student.profile');

    Route::put('/student/profile/update', [studentController::class, 'updateProfile'])
       ->middleware('auth:student')->name('student.updateProfile');

// internship
Route::post('/internships/store', [InternshipController::class, 'store'])
    ->middleware('auth:hr')->name('internships.store');

Route::post('/apply/{id}', [StudentController::class, 'apply'])->name('student.apply');

