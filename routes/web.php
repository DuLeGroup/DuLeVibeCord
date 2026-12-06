<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Laravel\Pail\ValueObjects\Origin\Console;

Route::get("/", function () {
    if (Session::get("logined")) {
        return view('index', [
            "username" =>
                Session::get("username"),
            "name" =>
                Session::get("name"),
        ]);
    }
    return redirect('/start');
});

Route::get("/start", function () {
    if (Session::get('logined')) {
        return redirect('/');
    }
    return view('start');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::group(["prefix" => "auth"], function () {
    Route::post("reg", [AuthController::class, "regestration"])->name('regestration');
});

