<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('home.index');
});
Route::get('/', [HomeController::class, 'index']);
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/home', [AdminController::class, 'index'])->middleware(['auth', 'admin']);
Route::get('/category_page', [AdminController::class, 'category_page'])->middleware(['auth', 'admin']);
Route::get('/add_book', [AdminController::class, 'add_book'])->middleware(['auth', 'admin']);
Route::post('/store_book', [AdminController::class, 'store_book'])->middleware(['auth', 'admin']);
Route::get('/show_book', [AdminController::class, 'show_book'])->middleware(['auth', 'admin']);
Route::get('/cat_delete/{id}', [AdminController::class, 'cat_delete'])->middleware(['auth', 'admin']);
Route::post('/add_category', [AdminController::class, 'add_category'])->middleware(['auth', 'admin']);
Route::get('/edit_category/{id}', [AdminController::class, 'edit_category'])->middleware(['auth', 'admin']);
Route::post('/update_category/{id}', [AdminController::class, 'update_category'])->middleware(['auth', 'admin']);
Route::get('/book_delete/{id}', [AdminController::class, 'book_delete'])->middleware(['auth', 'admin']);
Route::get('/edit_book/{id}', [AdminController::class, 'edit_book'])->middleware(['auth', 'admin']);
Route::post('/update_book/{id}', [AdminController::class, 'update_book'])->middleware(['auth', 'admin']);
Route::get('/book_details/{id}', [HomeController::class, 'book_details']);
Route::get('/borrow_books/{id}', [HomeController::class, 'borrow_books']);
Route::get('/borrowed_books', [AdminController::class, 'borrowed_books'])->middleware(['auth', 'admin']);
Route::get('/approve_book/{id}', [AdminController::class, 'approve_book'])->middleware(['auth', 'admin']);
Route::get('/rejected_book/{id}', [AdminController::class, 'rejected_book'])->middleware(['auth', 'admin']);
Route::get('/return_book/{id}', [AdminController::class, 'return_book'])->middleware(['auth', 'admin']);
Route::get('/book_history', [HomeController::class, 'book_history']);
Route::get('/cancel_req/{id}', [HomeController::class, 'cancel_req']);
Route::get('/explore', [HomeController::class, 'explore']);
Route::get('/search', [HomeController::class, 'search']);
Route::get('/cat_search/{id}', [HomeController::class, 'cat_search']);
Route::get('/canceled_requests', [HomeController::class, 'canceled_requests']);
Route::get('/restore_request/{id}', [HomeController::class, 'restore_request']);
Route::get('/force_delete_request/{id}', [HomeController::class, 'force_delete_request']);
Route::get('/deleted_categories', [AdminController::class, 'deleted_categories'])->middleware(['auth', 'admin']);
Route::get('/restore_category/{id}', [AdminController::class, 'restore_category'])->middleware(['auth', 'admin']);
Route::get('/force_delete_category/{id}', [AdminController::class, 'force_delete_category'])->middleware(['auth', 'admin']);
Route::get('/deleted_books', [AdminController::class, 'deleted_books'])->middleware(['auth', 'admin']);
Route::get('/restore_book/{id}', [AdminController::class, 'restore_book'])->middleware(['auth', 'admin']);
Route::get('/force_delete_book/{id}', [AdminController::class, 'force_delete_book'])->middleware(['auth', 'admin']);