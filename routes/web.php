<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ], function(){
    Route::get('/', function () {
        return view('sitio.pages.home');
    });
    Route::get(LaravelLocalization::transRoute('routes.home'), [\App\Http\Controllers\SitioController::class, 'home'])->name('inicio');
    Route::get(LaravelLocalization::transRoute('routes.areas'), [\App\Http\Controllers\SitioController::class, 'areas'])->name('areas');
    Route::get(LaravelLocalization::transRoute('routes.contact'), [\App\Http\Controllers\SitioController::class, 'contact'])->name('contact');
    Route::get(LaravelLocalization::transRoute('routes.about'), [\App\Http\Controllers\SitioController::class, 'about'])->name('about');
    Route::get(LaravelLocalization::transRoute('routes.blog'), [\App\Http\Controllers\SitioController::class, 'blog'])->name('blog');
    Route::get(LaravelLocalization::transRoute('routes.show'. '/{id}'), [\App\Http\Controllers\SitioController::class, 'show'])->name('blog.mostrar');
    Route::post('/sendmessage',[App\Http\Controllers\SitioController::class, 'sendmessage'])->name('sendmessage');
});

Auth::routes();

Route::get('/admin/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware'=>['auth']], function(){
    Route::group(['prefix'=>'mensajes'], function() {
        Route::get('/index', [App\Http\Controllers\MensajeController::class, 'index'])->name('mns.index');
        Route::get('/show/{id}', [App\Http\Controllers\MensajeController::class, 'show'])->name('mns.show');
    });
    Route::group(['prefix'=>'blogs'], function() {
        Route::get('/index', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
        Route::get('/show/{id}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
        Route::get('/create', [App\Http\Controllers\BlogController::class, 'create'])->name('blog.create');
        Route::post('/upload', [App\Http\Controllers\BlogController::class, 'upload'])->name('blog.upload');
        Route::put('/update/{id}', [App\Http\Controllers\BlogController::class, 'update'])->name('blog.update');
        Route::get('/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit'])->name('blog.edit');
        Route::get('/delete/{id}', [App\Http\Controllers\BlogController::class, 'delete'])->name('blog.delete');
        Route::delete('/destroy/{id}', [App\Http\Controllers\BlogController::class, 'destroy'])->name('blog.destroy');
    });
});
