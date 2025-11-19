<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/employer', function(){
    return view('employer.login');
});

Route::get('/employer/register', function(){
    return view('employer.register');
});

Route::get('/employer/dashboard', function(){
    return view('employer.dashboard');
});
