<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\EventController;
use App\Models\Event;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WelcomeController;


Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/', function () {
    $events = Event::where('status', 'active')
        ->orderBy('start_time', 'asc')
        ->get();

    return view('welcome', compact('events'));
});
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [EventController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('events', EventController::class);
});
Route::resource('members', MemberController::class);
Route::post('/event/store', [App\Http\Controllers\EventController::class, 'store'])->name('event.store');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
Route::get('/events/{event}/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
Route::post('/events/{event}/candidates', [CandidateController::class, 'store'])->name('candidates.store');
Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', EventController::class);
    Route::resource('candidates', CandidateController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class);
    Route::resource('candidates', CandidateController::class);
});

Route::get('/', function () {
    $events = Event::latest('id')->get();   // ambil semua event
    return view('welcome', compact('events'));
});

require __DIR__.'/auth.php';
