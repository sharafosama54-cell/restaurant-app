<?php

use App\Http\Controllers\MealController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// الصفحات الثابتة
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/hours', 'pages.hours')->name('hours');

// فلترة الوجبات حسب التصنيف (المطلب الإضافي)
Route::get('/meals/category/{name}', [MealController::class, 'category'])
    ->whereIn('name', ['grills', 'sandwiches', 'desserts'])
    ->name('meals.category');

Route::resource('meals', MealController::class)->only(['index', 'show']);

// أي رابط غير موجود
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
