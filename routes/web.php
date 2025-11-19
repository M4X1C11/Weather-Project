<?php

use App\Http\Controllers\AdminForecastsController;
use App\Http\Controllers\AdminWeatherController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/





Route::get('/', function () {
    return view("welcome");
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});


Route::get('/shop', function () {
    return view('shop');
});


Route::get("/prognoza", [WeatherController::class, 'index']);







Route::view("/admin/weather", "admin.weather_index");

Route::post('/admin/weather/update', [AdminWeatherController::class, 'update'])->name("weather.update");




Route::get('/forecast/{name}', [CityController::class, 'showForecast'])->name('city.forecast');

Route::get('/search', [CityController::class, 'search'])->name('city.search');

Route::get('/search-results', [CityController::class, 'searchCities'])->name('city.search_results');
// domaci
Route::view("/admin/forecasts" , "admin.forecasts_index");

Route::post("/admin/forecasts/create", [AdminForecastsController::class, 'create'])->name('forecast.create');

























Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
