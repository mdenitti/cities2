<?php

use Illuminate\Support\Facades\Route;
use App\Models\City;

Route::get('/', function () {
    $cities = City::paginate(10);
    return view('welcome', compact('cities'));
    
});
