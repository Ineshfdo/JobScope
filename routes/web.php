<?php

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Job Posts Routes
//All Listings
Route::get('/', [ListingController::class, 'index']);

//Show Create Form
Route::get('/listings/create', [ListingController::class, 'create'])->middleware('auth');


//Store The Create Form Job Posting Data
Route::post('/listings', [ListingController::class, 'store'])->middleware('auth');


//Show Edit Form
Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->middleware('auth');


//Store The Edit Form Job Posting Data
Route::put('/listings/{listing}', [ListingController::class, 'update'])->middleware('auth');

//Delete The Job Post 
Route::delete('/listings/{listing}', [ListingController::class, 'destory'])->middleware('auth');


//Show Manage Listings Form
Route::get('/listings/manage', [ListingController::class, 'manage'])->middleware('auth');

//Single Listing
Route::get('/listings/{listing}', [ListingController::class, 'show']);



//User Authentications Routes
//Show The Register Form
Route::get('/register', [UserController::class, 'create'])->middleware('guest');

//Create And Store The Register Form User's Data
Route::post('/users', [UserController::class, 'store']);

//Log User Out
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');

//Show Login Form
Route::get('/login',[UserController::class, 'login'])->name('login')->middleware('guest');

//Get The Login In User
Route::post('/users/authenticate', [UserController::class, 'authenticate']);