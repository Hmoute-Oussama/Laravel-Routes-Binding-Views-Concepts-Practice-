<?php

use App\Http\Controllers\PageController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Route::view() renvoie directement une vue sans controller.
Route::view('/mon-cv', 'cv')->name('cv');

// Route::redirect() renvoie une redirection vers une autre URL.
Route::redirect('/google', 'https://google.com')->name('google.redirect');

// Route de base qui utilise un controller.
Route::get('/', [PageController::class, 'home'])->name('home');

// Route avec paramètre simple dans l'URL.
Route::get('/about/{name?}', [PageController::class, 'about'])->name('about');

// Route de controller simple sans paramètre.
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Route closure simple pour comprendre les routes anonymes.
Route::get('/hello/{name}', function (string $name) {
    return "Bonjour {$name} — ceci est une route closure simple.";
})->name('hello');

// Binding explicit du paramètre {user} au modèle App\Models\User.
Route::model('user', User::class);
Route::get('/user/{user}', [PageController::class, 'profile'])->name('user.profile');
