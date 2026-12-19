<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Основные страницы
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => 'home page')->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

Route::get('/page/1', [PageController::class, 'show1'])->name('pages.first');
Route::get('/page/2', [PageController::class, 'show2'])->name('pages.second');
Route::get('/page/3', [PageController::class, 'show3'])->name('pages.third');

/*
|--------------------------------------------------------------------------
| Материалы и статьи
|--------------------------------------------------------------------------
*/

Route::get('/posts', [PostController::class, 'all'])->name('posts.index');
Route::get('/posts/page/{page}', fn (int $page) => 'page number ' . $page)
    ->whereNumber('page')
    ->name('posts.page');

Route::get('/post/all', [PostController::class, 'all'])->name('posts.all');
Route::get('/post/{id}', [PostController::class, 'show'])
    ->whereNumber('id')
    ->name('posts.show');

Route::get('/article', [ArticleController::class, 'show'])->name('articles.show');

/*
|--------------------------------------------------------------------------
| Пользователи
|--------------------------------------------------------------------------
*/

Route::get('/user', [UserController::class, 'index'])->name('users.index');
Route::get('/user/all', [UserController::class, 'all'])->name('users.all');
Route::get('/user/profile', fn () => 'profile')->name('users.profile');
Route::get('/user/name/{name}', [UserController::class, 'show'])->name('users.show');
Route::get('/user/{surname}/{name}', [UserController::class, 'showFull'])
    ->name('users.full');

/*
|--------------------------------------------------------------------------
| Дополнительные примеры маршрутизации
|--------------------------------------------------------------------------
*/

Route::get('/city/{name}', [CityController::class, 'show'])->name('cities.show');

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/post/all', fn () => 'all')->name('posts.all');
    Route::get('/post/{id}', fn (int $id) => (string) $id)
        ->whereNumber('id')
        ->name('posts.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', fn () => 'all')->name('users.index');
    Route::get('/user/{id}', fn (int $id) => (string) $id)
        ->whereNumber('id')
        ->name('users.show');
});

Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/products', fn () => 'all')->name('products.index');
    Route::get('/product/{id}', fn (int $id) => (string) $id)
        ->whereNumber('id')
        ->name('products.show');
    Route::get('/category/{id}', fn (int $id) => (string) $id)
        ->whereNumber('id')
        ->name('categories.show');
});

Route::get('/users/sort/{order}', fn (string $order) => 'sort: ' . $order)
    ->whereIn('order', ['name', 'surname', 'age'])
    ->name('users.sort');
