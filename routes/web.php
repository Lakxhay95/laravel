<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MyNewContorller;

Route::get('/', function () {
    return view('welcome');
});

route::redirect('/', 'home');

Route::get('/home', function(){
    return view('home');
});

route::get('something', [MyNewContorller::class, 'print']);

// Controller
route::get('sample',[UserController::class, 'getUser']);
route::get('name/{name}', [UserController::class, 'getRouteName']);

// Route::view('/', 'about');
Route::get('/about/{name}', function($name) {
    // echo $name;
    return view('about', ['name'=>$name]);
});

route::get('sample/{name}', [UserController::class, 'getName']);

// Route::get('/black/{name}', function($name){
//     return view('black', ['some'=>$name]);
// });

route::get('example/{clue}', function($clue){
    return view('black', ['sample'=>$clue]);
});