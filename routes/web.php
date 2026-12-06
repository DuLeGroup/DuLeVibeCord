<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessengerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MessengerController::class, 'index'])->middleware('auth')->name('home');
Route::view('/start', 'auth')->middleware('guest')->name('start');
Route::post('/auth/register', [AuthController::class, 'register'])->middleware(['guest', 'throttle:10,1'])->name('register');
Route::post('/auth/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:10,1'])->name('login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/chats/{conversation}/messages', [MessengerController::class, 'sendMessage'])->name('messages.store');
    Route::get('/chats/{conversation}/updates', [MessengerController::class, 'messageUpdates'])->name('chats.updates');
    Route::post('/messages/{message}/reactions', [MessengerController::class, 'toggleReaction'])->name('messages.reactions');
    Route::delete('/messages/{message}', [MessengerController::class, 'deleteMessage'])->name('messages.destroy');
    Route::post('/chats/direct/{user}', [MessengerController::class, 'createDirect'])->name('chats.direct');
    Route::post('/chats/group', [MessengerController::class, 'createGroup'])->name('chats.group');
    Route::post('/friends', [MessengerController::class, 'addFriend'])->name('friends.store');
    Route::post('/friends/{friendship}/respond', [MessengerController::class, 'respondToFriend'])->name('friends.respond');
    Route::put('/profile', [MessengerController::class, 'updateProfile'])->name('profile.update');
});
