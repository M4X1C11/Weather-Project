<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\CitiesModel;
use App\Models\ForecastModel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class CityController extends Controller
{
    // Ova metoda služi samo za redirekciju (ako je koristite)
    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:100',
        ]);
        
        $cityName = $request->input('city');

        Artisan::call('get:real-weather', ['city' => $cityName]);
        
        return redirect()->route('city.forecast', ['name' => $cityName]);
    }

    public function showForecast($name)
    {
        $city_object = CitiesModel::where('name', $name)->first();

        if (!$city_object) {
             Artisan::call('get:real-weather', ['city' => $name]);
             $city_object = CitiesModel::where('name', $name)->first();
        }

        if (!$city_object) {
            return redirect('/')->with('error', "Grad '$name' nije pronađen ni nakon ažuriranja.");
        }

        $prognoze = ForecastModel::where('city_id', $city_object->id)
                                 ->orderBy('forecast_date')
                                 ->get();
        
        return view('forecasts', [
            'city_object' => $city_object, 
            'prognoze' => $prognoze 
        ]);
    }

    public function searchCities(Request $request)
    {
        $query = $request->input('city');

        if (empty($query)) {
            return redirect('/')->with('error', 'Molimo unesite naziv grada za pretragu.');
        }

        try {
            Artisan::call('get:real-weather', ['city' => $query]);
        } catch (\Exception $e) {
        }

        $cities = CitiesModel::where('name', 'LIKE', '%' . $query . '%')
                             ->orderBy('name')
                             ->get();

        $userFavourites = [];

        if (Auth::check()) {
            $userFavourites = Auth::user()->cityFavourites;
            $userFavourites = $userFavourites->pluck('city_id')->toArray();
        }

        return view('city_list', compact('cities', 'query', 'userFavourites')); 
    }
}