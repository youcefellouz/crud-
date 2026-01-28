<?php

use App\Http\Controllers\AuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;

Route::apiResource('authors', AuthorController::class);
Route::apiResource('authors.books', AuthorController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('categories.books', CategoryController::class);
Route::apiResource('loans', LoanController::class);
Route::apiResource('loans.book', LoanController::class);
Route::apiResource('books', BookController::class);
Route::apiResource('books.loans', BookController::class);