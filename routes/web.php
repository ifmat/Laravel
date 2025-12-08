<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/ali/{id?}/{name}/{age}/{city}', function ($id = 0, $name, $age, $city) {
    echo "ali id is  id =$id/ name =  $name/age = $age/ $city";
})->name('ali');

route::group(function (){

});
