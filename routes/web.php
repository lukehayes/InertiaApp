<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FooController;


Route::get('/', [FooController::class,'index']);
