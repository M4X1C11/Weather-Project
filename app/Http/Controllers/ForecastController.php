<?php

namespace App\Http\Controllers;

use App\Models\CitiesModel;
use App\Models\ForecastModel;
use Illuminate\Http\Request;

class ForecastController extends Controller
{
    public function index(CitiesModel $city)
    {
        $prognoze = ForecastModel::where('city_id', $city->id)
                                 ->orderBy('forecast_date')
                                 ->get();
        
        return view("forecasts", compact('prognoze', 'city'));
    }
}