<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\ExternalPostController;
use App\Http\Controllers\PostDocumentController;


Route::get(
    '/products/{product}/total',
    [ProductController::class, 'total']
);

Route::get('external-posts', [ExternalPostController::class, 'fetchAndSave']);

Route::post('products', [ProductController::class, 'store']);
Route::get('products', [ProductController::class, 'index']);
Route::put('/products/{id}',[ProductController::class,'update']);
Route::delete('/products/{id}',[ProductController::class,'delete']);
Route::get('/products/{id}', [ProductController::class, 'show']);



Route::post('categories', [CategoryController::class, 'store']);
Route::get('categories', [CategoryController::class, 'index']);
Route::put('categories/{id}', [CategoryController::class, 'update']);
Route::delete('categories/{id}', [CategoryController::class, 'delete']);
Route::get('category/{category}/products', [ProductController::class, 'categoryProducts']);


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('/users', [AuthController::class, 'users']);

Route::middleware('auth:sanctum')->group(function () {
	// Route::get('posts', [PostController::class, 'index']);
	Route::post('/posts/{post}/documents', [PostDocumentController::class,'store']);
Route::middleware('role:admin')->group(function () {

	// Route::post('posts', [PostController::class, 'store']);
	// Route::put('posts/{id}', [PostController::class, 'update']);
	// Route::delete('posts/{id}', [PostController::class, 'delete']);
	Route::get('/posts/trashed', [PostController::class, 'trashed']);
	Route::patch('/posts/{id}/restore',[PostController::class, 'restore']);
	Route::delete('/posts/{id}/force-delete', [PostController::class, 'forceDelete']
);
});
});

Route::post('comments', [CommentController::class, 'store']);

Route::middleware('auth:sanctum')->group(function(){
	Route::post('/orders', [OrderController::class, 'store']);
});
Route::middleware('auth:sanctum')->post('/transfer', [TransferController::class, 'transfer']);


Route::post('posts', [PostController::class, 'store']);
	Route::put('posts/{id}', [PostController::class, 'update']);
	Route::delete('posts/{id}', [PostController::class, 'delete']);
		Route::get('posts', [PostController::class, 'index']);
		Route::get('/posts/{id}', [PostController::class, 'show']);
