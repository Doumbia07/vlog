<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;


//Routes publiques - accessibles uniquement si connecté


// Page d'accueil - redirige vers login si pas connecté
Route::get('/', [PostController::class, 'index'])
    ->middleware('auth')
    ->name('home');


//Routes des Vlogs
//index, show  : auth requis (tout le monde connecté peut voir)
//create, store, edit, update, destroy : auth requis

Route::resource('posts', PostController::class)
    ->middleware('auth');


//Routes Commentaires et Likes - auth requis

Route::middleware('auth')->group(function () {

    // Ajouter un commentaire sur un vlog
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    // Supprimer son propre commentaire
    Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Liker / unliker un vlog
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])
        ->name('posts.like');
});


//Dashboard - page personnelle de l'utilisateur connecté
//Affiche uniquement SES vlogs avec stats

Route::get('/dashboard', function () {
    $posts = auth()->user()
        ->posts()
        ->with(['likes', 'comments'])
        ->latest()
        ->paginate(10);

    return view('dashboard', compact('posts'));
})->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




require __DIR__ . '/auth.php';
