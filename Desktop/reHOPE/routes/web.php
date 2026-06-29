<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProstheticsController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProstheticPartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'verified','role:doctor'])->group(function () {
    Route::resource('/doctor', DoctorController::class);
})->name('doctor');


Route::middleware(['auth', 'verified','role:patient'])->group(function () {

    Route::resource('/patient', PatientController::class);
    Route::post('/patient/store', [PatientController::class, 'store'])->name('patient.store');

//    Route::get('/patient', [PatientController::class, 'showProfile'])->name('patient.showProfile');
});
Route::put('/patients/{id}/approve', [DoctorController::class, 'approve'])->name('patients.approve');
Route::put('/patients/{id}/reject', [DoctorController::class, 'reject'])->name('patients.reject');

Route::middleware(['auth', 'verified','role:company'])->group(function () {

    Route::resource('/company', CompanyController::class);

});

//Route::post('/company/events/store', [App\Http\Controllers\EventController::class, 'store'])
//    ->name('company.events.store');

//Route::post('/company/events/store', [CompanyController::class, 'store']);
Route::middleware(['auth','role:company'])->post('/company/events/store', [CompanyController::class, 'store']);

//Route::post('/company/events/store', [CompanyController::class, 'store'])->middleware('auth')->name('company.events.store');

Route::post('/events/store', [EventController::class, 'store']);

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('admin');

Route::get('/stories', [StoryController::class, 'index'])
    ->name('stories');
//Route::get('/Prosthetics', [ProstheticsController::class, 'index'])
//    ->name('Prosthetics');
Route::post('/patient/documents/store', [PatientDocumentController::class, 'store'])
    ->name('patient.documents.store');
Route::delete('/admin/users/{id}/remove', [AdminController::class, 'removeUser'])
    ->name('admin.users.remove');
Route::patch('/admin/events/{event}/approve', [AdminController::class, 'approveEvent'])
    ->name('admin.events.approve');

Route::patch('/admin/events/{event}/reject', [AdminController::class, 'rejectEvent'])
    ->name('admin.events.reject');


// صفحة الأطراف العامة
// صفحة الأطراف العامة (المستخدمين)
Route::get('/prosthetics', [ProstheticPartController::class, 'index'])->name('Prosthetics');

// صفحة الأطراف للادمن
Route::get('/admin/prosthetics', [ProstheticPartController::class, 'adminIndex'])->middleware('auth', 'admin');
Route::post('/admin/prosthetics', [ProstheticPartController::class, 'store']);  // إضافة
Route::delete('/admin/prosthetics/{id}', [ProstheticPartController::class, 'destroy']); // حذف

require __DIR__.'/auth.php';
