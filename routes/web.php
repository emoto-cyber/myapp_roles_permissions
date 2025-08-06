<?php

use App\Http\Controllers\LecturerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Admin\UserRoleController;

Route::get('/', function () {
    return view('welcome');
});

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/users', [UserController::class, 'index'])->name('users.index');
// });




    Route::get (    '/users', [UserRoleController::class, 'index']) ->name('users.index');
    //  Route::get ('admin/dashboard', ) ->name('admin.dashboard');

    Route::get('/roles/{role}', [UserRoleController::class, 'edit']);








Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', [UserRoleController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/{user}/assign-role', [UserRoleController::class, 'assignRole'])->name('admin.users.assign-role');
});





// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/students/index', fn () => view(''))->name('students.index');
// });

// Route::middleware(['auth', 'role:lecturer'])->group(function () {
//     Route::get('/lecturer/dashboard', fn () => view('lecturer.dashboard'))->name('lecturer.dashboard');
// });

// Route::middleware(['auth', 'role:student'])->group(function () {
// Route::get('/students/{student}', function ($student) {

//     return view('students.show', ['student' => $student]);
// })->name('students.show');
// });



// Route::resource('lecturers', StudentController::class);





Route::get('/dashboard', function () {
    return view('admin.dashboard');








})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/users', [RoleController::class,'assignrole'])->name('role.edit');
    //  Route::get('/users', [RoleController::class,'assignrole'])->name('role.edit');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('lecturers', LecturerController::class);
    Route::resource('students', StudentController::class);



});

  







require __DIR__.'/auth.php';

