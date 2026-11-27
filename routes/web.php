<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('products.index');
});

// ROUTE API PRODUCT
Route::get('api/products', [
    ProductController::class,
    'apiData'
])->name('products.api');

// ROUTE CRUD PRODUCT
Route::resource('products', ProductController::class);


// ROUTE API MEMBER
Route::get('api/members', [
    MemberController::class,
    'apiData'
])->name('members.api');

// ROUTE CRUD MEMBER
Route::resource('members', MemberController::class);
