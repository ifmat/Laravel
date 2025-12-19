<?php
//
//use Illuminate\Support\Facades\Route;
//
////Route::get('/', function () {
////    return view('welcome');
////});
////Route::get('/home', function () {
////    return view('home');
////});
//Route::get('/ali/{id?}/{name}/{age}/{city}', function ($id = 0, $name, $age, $city) {
//    echo "ali id is  id =$id/ name =  $name/age = $age/ $city";
//})->name('ali');
////
////Route::prefix('admin')->group(function () {
////    Route::get('/admin', function () {
////        echo "admin";
////    });
////});
////Route::fallback(function () {
////    return view('404');
////
////});
//Route::get('/', function () {
//    return view('welcome');
//});
//Route::get('/home', function () {
//    return view('home');
//});
//Route::match(['get', 'post'], '/about', function () {
//
//    return 'about';
//})->name('s');
//
//Route::get('contorll', [\App\Http\Controllers\homecontorller::class, 'index'])->name('contorll');
//
//Route::prefix('admin')->group([function () {
//
//    Route::get('Add_Admin', [\App\Http\Controllers\homecontorller::class, 'Add_Admin'])->name('Add_Admin');
//    Route::put('Edit_Admin', [\App\Http\Controllers\homecontorller::class, 'Edit_Admin'])->name('Edit_Admin');
//    Route::get('Delete_Admin', [\App\Http\Controllers\homecontorller::class, 'Delete_Admin'])->name('Delete_Admin');
//    Route::resource('category', \App\Http\Controllers\admin\CategoryController::class);
//
//}]);
//Route::get('register', function () {
//    return ('register');
//});
//Route::fallback(function () {
//    return view('404');
//});


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('/');
Route::get('/home', function () {
    return view('home');
});
Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('/product', function () {
    return 'product';
})->name('product');
Route::get('/list_user', function () {
    return 'list_user';
})->name('list_user');
