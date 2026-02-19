<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\SpecialityController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TopicNewsController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\Auth\SocialiteController;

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

Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

Route::middleware(['auth', 'checkbanned'])->group(function () {
    // homepage route
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Profile route
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // chat
    Route::get('/community', [PostController::class, 'chat'])->name('chat.index');
    Route::get('/chat', [PostController::class, 'index'])->name('community.chat');
    Route::post('/chat', [PostController::class, 'store'])->name('community.store');
    Route::get('/chat/{id}/edit', [PostController::class, 'edit'])->name('community.edit');
    Route::put('/chat/{id}', [PostController::class, 'update'])->name('community.update');
    Route::delete('/chat/{id}', [PostController::class, 'destroy'])->name('community.destroy');
    // comment
    Route::post('/comment/{id}', [CommentController::class, 'store'])->name('comment.store');
    Route::get('/comment/{id}/edit', [CommentController::class, 'edit'])->name('comment.edit');
    Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->name('comment.destroy');
    // topics and news
    Route::get('/topics', [TopicNewsController::class, 'topic'])->name('topic.index');
    Route::get('/topics/{id}', [TopicNewsController::class, 'news'])->name('new.index');
    Route::get('/news/{id}/detail', [TopicNewsController::class, 'detail'])->name('new.detail');
    // appointment
    Route::get('/appointment/history', [AppController::class, 'userIndex'])->name('appointment.userIndex');
    Route::get('/appointment/create', [AppController::class, 'create'])->name('appointment.create');
    Route::post('/appointment', [AppController::class, 'store'])->name('appointment.store');
    Route::get('/appointments/available-slots', [AppController::class, 'getAvailableSlots'])->name('appointments.available-slots');
    Route::post('/cancel/{id}', [AppController::class, 'cancel'])->name('appointment.cancel');
    Route::get('/appointments/doctors-by-specialty', [AppController::class, 'getDoctorsBySpecialty'])->name('appointments.doctors-by-specialty');

    // suggestion
    Route::get('/suggestion', [SuggestionController::class, 'create'])->name('suggestion.index');
    Route::post('/suggestion', [SuggestionController::class, 'store'])->name('suggestion.store');
    // doctor
    Route::get('/doctor', [FrontController::class, 'index'])->name('frontdoctor.index');
});

Route::middleware(['auth', 'permission:access dashboard', 'checkbanned'])->prefix('doctor')->group(function () {
    Route::get('/welcome', function () {
        return view('Admin.welcome');
    })->name('doctor.welcome');
    // user route
    Route::get('/user', [UserController::class, 'index'])->name('users.index');
    Route::get('/user/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('users.update');
    // slide route
    Route::get('/slide', [SlideController::class, 'index'])->name('slides.index');
    Route::post('/slide', [SlideController::class, 'store'])->name('slides.store');
    Route::get('/slide/{id}', [SlideController::class, 'edit'])->name('slides.edit');
    Route::put('/slide/{id}', [SlideController::class, 'update'])->name('slides.update');
    Route::delete('/slide/{id}', [SlideController::class, 'destroy'])->name('slides.destroy');
    // speciality route
    Route::get('/speciality', [SpecialityController::class, 'index'])->name('specialities.index');
    Route::post('/speciality', [SpecialityController::class, 'store'])->name('specialities.store');
    Route::get('/speciality/{id}', [SpecialityController::class, 'edit'])->name('specialities.edit');
    Route::put('/speciality/{id}', [SpecialityController::class, 'update'])->name('specialities.update');
    Route::delete('/speciality/{id}', [SpecialityController::class, 'destroy'])->name('specialities.destroy');
    // topic route
    Route::get('/topic', [TopicController::class, 'index'])->name('topics.index');
    Route::post('/topic', [TopicController::class, 'store'])->name('topics.store');
    Route::get('/topic/{id}', [TopicController::class, 'edit'])->name('topics.edit');
    Route::put('/topic/{id}', [TopicController::class, 'update'])->name('topics.update');
    Route::delete('/topic/{id}', [TopicController::class, 'destroy'])->name('topics.destroy');
    // news route
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');
    Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
    // calendar route
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    // appointment
    Route::get('/appointment', [AppController::class, 'adminIndex'])->name('appointment.adminIndex');
    Route::get('/appointment/{id}/edit', [AppController::class, 'edit'])->name('appointment.edit');
    Route::put('/appointment/{id}', [AppController::class, 'update'])->name('appointment.update');
    Route::delete('/appointment/{id}', [AppController::class, 'destroy'])->name('appointment.destroy');
    // suggestion
    Route::get('/suggestion', [SuggestionController::class, 'adminIndex'])->name('suggestion.adminIndex');
    Route::get('/suggestion/{id}/edit', [SuggestionController::class, 'edit'])->name('suggestion.edit');
    Route::put('/suggestion/{id}', [SuggestionController::class, 'update'])->name('suggestion.update');
    Route::delete('/suggestion/{id}', [SuggestionController::class, 'destroy'])->name('suggestion.destroy');
});

require __DIR__ . '/auth.php';
