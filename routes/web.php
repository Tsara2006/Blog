<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('index', [
        'articles' => \App\Models\Article::latest()->get(),
    ]);
});

// lire un article
Route::get('article/{id}', [ArticleController::class, 'show'])->name('article.show');

//route login
Route::get('login', [LoginController::class, 'show'])->name('login');

//post pour récupérer les données du formulaire de login
Route::post('login', [LoginController::class, 'login'])->name('login');

//route avec post pour se déconnecter
Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

//route dashboard
Route::get('dashboard', [DashboardController::class, 'index'])
->name('dashboard') 

//middleware auth pour s'assurer que l'utilisateur est connecté
->middleware('auth');
 
//route pour créer un article
Route::get('create', [DashboardController::class, 'create'])
->name('create') 
->middleware('auth');

//route avec post pour enregistrer un article
Route::post('store', [DashboardController::class, 'store'])
->name('store')
->middleware('auth');

// route pour éditer un article
Route::get('edit/{id}', [DashboardController::class, 'edit'])
->name('edit')
->middleware('auth');

// route avec post pour mettre à jour un article
Route::post('update/{id}', [DashboardController::class, 'update'])
->name('update')
->middleware('auth');

// route pour la page de confirmation de suppression
Route::get('delete/{id}', [DashboardController::class, 'delete'])
->name('delete')
->middleware('auth');

// route avec post pour supprimer un article
Route::post('destroy/{id}', [DashboardController::class, 'destroy'])
->name('destroy')
->middleware('auth');


