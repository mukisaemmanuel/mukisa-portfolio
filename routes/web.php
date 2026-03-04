<?php
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/', function () {
    return view('welcome');
});
