<?php

use App\Http\Controllers\Emprunt;
use App\Http\Controllers\Exemplaire;
use App\Http\Controllers\Livre;
use App\Http\Controllers\Membre;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

#Routes pour membres
Route::get('membre',[Membre::class,'index'])->name('membre.index');

Route::get('/membre/create',[Membre::class,'create'])->name('membre.create');

Route::post('/membre/store',[Membre::class,'store'])->name('membre.store');

Route::get('/membre/edit/{id}',[Membre::class,'edit'])->name('membre.edit');

Route::put('/membre/update/{id}',[Membre::class,'update'])->name('membre.update');

Route::delete('/membre/delete/{id}',[Membre::class,'destroy'])->name('membre.delete');

#Routes pour livres
Route::get('/livres',[Livre::class,'index'])->name('livres.index');

Route::get('/livres/create',[Livre::class,'create'])->name('livres.create');

Route::post('/livres/store',[Livre::class,'store'])->name('livres.store');

Route::get('/livres/edit/{id}',[Livre::class,'edit'])->name('livres.edit');

Route::put('/livres/update/{id}',[Livre::class,'update'])->name('livres.update');

Route::delete('/livres/delete/{id}',[Livre::class,'destroy'])->name('livres.delete');

#Routes pour exemplaires
Route::get('/exemplaires',[Exemplaire::class,'index'])->name('exemplaires.index');

Route::get('/exemplaires/create',[Exemplaire::class,'create'])->name('exemplaires.create');

Route::post('/exemplaires/store',[Exemplaire::class,'store'])->name('exemplaires.store');

Route::get('/exemplaires/edit/{id}',[Exemplaire::class,'edit'])->name('exemplaires.edit');

Route::put('/exemplaires/update/{id}',[Exemplaire::class,'update'])->name('exemplaires.update');

Route::delete('/exemplaires/delete/{id}',[Exemplaire::class,'destroy'])->name('exemplaires.delete');

#Routes pour emprunts 
Route::get('/emprunts',[Emprunt::class,'index'])->name('emprunts.index');

Route::get('/emprunts/create',[Emprunt::class,'create'])->name('emprunts.create');

Route::post('/emprunts/store',[Emprunt::class,'store'])->name('emprunts.store');

Route::get('/emprunts/edit/{id}',[Emprunt::class,'edit'])->name('emprunts.edit');

Route::put('/emprunts/update/{id}',[Emprunt::class,'update'])->name('emprunts.update');

Route::delete('/emprunts/delete/{id}',[Emprunt::class,'destroy'])->name('emprunts.delete');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
