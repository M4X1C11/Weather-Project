<?php

use App\Http\Controllers\AdminForecastsController;
use App\Http\Controllers\AdminWeatherController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserCities;
use App\Http\Controllers\WeatherController;
use App\Http\Middleware\AdminCheckMiddleware;
use Illuminate\Support\Facades\Auth;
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

    $userFavourites = [];
    $user = Auth::user();

    if($user !== null)
    {
        $userFavourites = \App\Models\UserCities::where('user_id', $user->id)->get();
      
    }

    return view("welcome", compact('userFavourites'));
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










Route::get('/forecast/{name}', [CityController::class, 'showForecast'])->name('city.forecast');

Route::get('/search', [CityController::class, 'search'])->name('city.search');

Route::get('/search-results', [CityController::class, 'searchCities'])->name('city.search_results');



//UserCities
Route::get('/user-cities/favourite/{city}', [UserCities::class, 'favourite'])->name("city.favourite");
Route::get('/user-cities/unfavourite/{city}', [UserCities::class, 'unfavourite'])->name("city.unfavourite");

Route::get('/forecast/{city:name}', [ForecastController::class, 'index'])->name('forecast.permalink');
Route::prefix('admin')->middleware(AdminCheckMiddleware::class)->group(function () {

    Route::view('/weather', 'view::admin.weather_index');
    Route::post('/admin/weather/update', [AdminWeatherController::class, 'update'])->name('weather.update');

    Route::view('/forecasts', 'view::admin.forecast_index');
    Route::post('/forecasts/create', [AdminForecastsController::class, 'create'])->name('forecasts.create');
    
});






















Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
