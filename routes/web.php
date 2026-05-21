<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/login');
});


// LOGIN PAGE
Route::get('/login', function () {
    return view('login');
});


// LOGIN FORM SUBMIT
Route::post('/login', function (Request $request) {

    $email = $request->email;
    $password = $request->password;

    // SIMPLE LOGIN CHECK
    if ($email == 'admin@gmail.com' && $password == '123456') {

        session(['user' => $email]);

        return redirect('/chat');
    }

    return back()->with('error', 'Invalid credentials');
});


// CHAT PAGE
Route::get('/chat', function () {

    if (!session()->has('user')) {
        return redirect('/login');
    }

    return view('chat');
});


// LOGOUT
Route::get('/logout', function () {

    session()->forget('user');

    return redirect('/login');
});