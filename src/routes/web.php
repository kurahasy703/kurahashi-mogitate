<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 商品一覧画面 (PG01)
Route::get('/products', [ProductController::class, 'index']);

// 商品検索 (PG05)
Route::get('/products/search', [ProductController::class, 'search']);

// 商品登録画面表示・登録処理 (PG04)
Route::get('/products/register', [ProductController::class, 'create']);
Route::post('/products/register', [ProductController::class, 'store']);

// 商品詳細画面 (PG02)
Route::get('/products/detail/{productId}', [ProductController::class, 'show']);

// 商品更新処理 (PG03)
Route::get('/products/{productId}/update', [ProductController::class, 'edit']);
Route::post('/products/{productId}/update', [ProductController::class, 'update']);

// 商品削除処理 (PG06)
Route::get('/products/{productId}/delete', [ProductController::class, 'confirmDelete']);
Route::post('/products/{productId}/delete', [ProductController::class, 'destroy']);
