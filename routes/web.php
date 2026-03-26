<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});
//http://127.0.0.1:8000/
Route::get('/about', function (){
    return view('about', [
        'title' => 'О автоматизированных системах',
        'description' => 'Автоматизированная система - это '
    ]);
});
//http://127.0.0.1:8000/about
//intarface IPay{
//    public function pay(int $amount): bool;
//}


Route::get('organisations/',[/app/Http/Controllers/OrganisationController::class, "index"])->name("organisations.index");