<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('home');})->name(name:'hm');

Route::get('/about-us',[PagesController::class,'aboutUs'])->name(name:'abt');


Route::get('/hello',[PagesController::class,'hello']);

Route::get('/hello/{nom}',[PagesController::class,'bonjourNom']);

Route::get('/hello/{gender}/{nom}',[PagesController::class,'bonjourGender']);


// SHOW USERS LIST :
Route::get('/users-list',[PagesController::class,'usersList'])->name(name:'user');

// SHOW PRODUCTS LIST :
Route::get('/products',[ProductsController::class,'productList'])->name(name:'prod');

// SHOW DETAILS OF A SPECIFIC PRODUCT : ===> we use (id) like a primary key(unique value)
Route::get('/product/{id}',[ProductsController::class,'product']);

// CREATE: ====> ADD
Route::get('/products/add',[ProductsController::class,'productAdd']);
Route::post('/store',[ProductsController::class,'store'])->name(name:'store');

// EDIT & UPDATE:
Route::get('/product/edit/{id}', [ProductsController::class, 'productEdit'])->name('productEdit');
Route::post('/product/update/{id}', [ProductsController::class, 'update'])->name('updateProduct');

// DELETE:
Route::post('/product/delete/{id}', [ProductsController::class, 'delete'])->name('deleteProduct');

//
// Route::delete('/product/delete/{id}', [ProductsController::class, 'delete'])->name('deleteProduct');






