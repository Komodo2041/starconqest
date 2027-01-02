<?php

use Illuminate\Support\Facades\Route;

Route::get('/', "App\Http\Controllers\MainController@list");


Route::match(["get", "post"], '/fuel-1tona', "App\Http\Controllers\MainController@fuel");
Route::match(["get", "post"], '/calcforce', "App\Http\Controllers\MainController@calcforce");
Route::match(["get", "post"], '/relativity', "App\Http\Controllers\MainController@relativity");
Route::match(["get", "post"], '/metforce', "App\Http\Controllers\MainController@metforce");

Route::get('/info/{id}', "App\Http\Controllers\MainController@info");
