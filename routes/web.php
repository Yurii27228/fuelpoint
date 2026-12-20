<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::view('/', 'home')->name('home');
Route::view('/fuel', 'fuel')->name('fuel');
Route::view('/services', 'services')->name('services');
Route::view('/contacts', 'contacts')->name('contacts');

Route::post('/contacts', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'message' => 'required|string|max:1000',
    ]);

    return redirect()->route('contacts')
        ->with('success', 'Дякуємо! Ваше повідомлення успішно надіслано.');
})->name('contacts.send');