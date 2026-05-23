<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $email = $request->email;
    $password = $request->password;

    if ($email == 'admin@gmail.com' && $password == '123456') {
        session(['user' => $email]);
        return redirect()->route('chat.index');
    }

    return back()->with('error', 'Invalid credentials');
});

Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

Route::post('/send-message', [ChatController::class, 'sendMessage'])->name('chat.send');
