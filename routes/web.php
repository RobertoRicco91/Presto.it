<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;

// homepage
Route::get('/', [PublicController::class,'homepage'])->name('homepage');
// ricerca articoli
Route::get('/article/search' , [PublicController::class, 'searchArticle'])->name('article.search');
// lingua
Route::post('/lingua/{lang}',[PublicController::class, 'setLanguage'])->name('setLocale');
// creazione articoli
Route::get('/article/create', [ArticleController::class,'create'])->name('article.create');
// pagine articoli
Route::get('/article/index', [ArticleController::class,'index'])->name('article.index');
// dettaglio articolo
Route::get('/article/show/{article}', [ArticleController::class,'show'])->name('article.show');
// dettaglio per categorie
Route::get('/category/{category}', [ArticleController::class, 'byCategory'])->name('byCategory');

// revisor
Route::get('/revisor/index', [RevisorController::class, 'index'])->middleware('isRevisor')->name('revisor.index');

Route::patch('/accept/{article}', [RevisorController::class, 'accept'])->name('accept');
Route::patch('/reject/{article}', [RevisorController::class, 'reject'])->name('reject');

Route::get('/revisor/request', [RevisorController::class, 'becomeRevisor'])->middleware('auth')->name('become.revisor');

Route::get('/make/revisor/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

Route::get('/revisor/reject-index' , [RevisorController::class, 'rejectIndex'])->name('revisor.rejectIndex');
