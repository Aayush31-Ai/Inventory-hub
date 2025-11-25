<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriresController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'indexLogin'])->name('login');
Route::get('/register', [AuthController::class, 'indexRegister'])->name('register');
Route::post('/auth-register', [AuthController::class, 'authRegister'])->name('auth.register');
Route::post('/auth-login', [AuthController::class, 'authLogin'])->name('auth.login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::post("/logout",[AuthController::class,'authLogout'])->name('auth.logout')->middleware('auth');

Route::get('/product-form',[ProductsController::class,'indexProductForm'])->name('product.form')->middleware('auth');

Route::post('/add-product',[ProductsController::class,'addProduct'])->name('add.product')->middleware('auth');

Route::get('/products',[ProductsController::class,'index'])->name('products')->middleware('auth');

Route::delete('/delete-product/{id}',[ProductsController::class,'deleteProduct'])->name('delete.product')->middleware('auth');
Route::put('/edit-product/{id}', [ProductsController::class,'editProduct'])->name('edit.product')->middleware('auth');
Route::get('/edit-product-form/{id}', [ProductsController::class,'indexEditProductForm'])->name('edit.product.form')->middleware('auth');

Route::get('/categories',[CategoriresController::class,'index'])->name('categories')->middleware('auth');
Route::post('/add-category',[CategoriresController::class,'addCategory'])->name('add.category')->middleware('auth');
Route::get('/category-form',[CategoriresController::class,'indexCategoryForm'])->name('category.form')->middleware('auth');
Route::delete('/delete-category/{id}',[CategoriresController::class,'deleteCategory'])->name('delete.category')->middleware('auth');
Route::put('/edit-category/{id}', [CategoriresController::class,'editCategory'])->name('edit.category')->middleware('auth');
Route::get('/edit-category-form/{id}', [CategoriresController::class,'indexEditCategoryForm'])->name('edit.category.form')->middleware('auth');
