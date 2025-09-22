
<?php

 use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\HomeController;
// use App\Http\Controllers\AuthController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('home');
})->name('home');

// صفحات الخدمات الأساسية
Route::get('/services', function () {
    return view('services');
})->name('services.index');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// صفحات المصادقة
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
