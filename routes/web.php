<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;
// LOGIN ADMIN
Route::get('/login', [AdminController::class,'loginPage']);
Route::post('/login',[AdminController::class,'login']);




// --  ADMIN SIDE --

// - category -
Route::get('/categories',[CategoryController::class,'index']);

Route::get('/categories/create',[CategoryController::class,'create']);

Route::post('/categories',[CategoryController::class,'store']);

Route::get('/categories/{id}/edit',[CategoryController::class,'edit']);

Route::post('/categories/{id}',[CategoryController::class,'update']);

// - company -
Route::get('/companies',[CompanyController::class,'index']);
Route::get('/company',[CompanyController::class,'create']);
Route::post('/company/create',[CompanyController::class,'store']);





//LOGIN USER

/// -- USER SIDE == 