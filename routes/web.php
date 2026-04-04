<?php
use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Color;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user', function () {
    return view('user');
})->middleware('admin');


Route::get('/color', function()
{
    return Color::all();

});
Route::get('/users', function()
{
    return User::all();

});
Route::get('/register', [AuthController::class,'ShowSignUp'])->name('register');
Route::post('/register', [AuthController::class,'SignUp'])->name('registration.register');

Route::get('/login', [AuthController::class,'ShowFormLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.submit');

Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('auth.dashboard');
})->middleware('auth')->name('dashboard');