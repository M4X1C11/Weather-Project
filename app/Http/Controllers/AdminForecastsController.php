<?php

namespace App\Http\Controllers;

use App\Models\ForecastModel;
use Illuminate\Http\Request;

class AdminForecastsController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            "city_id"       => ["required", "exists:cities,id"],
            "temperature"   => "required",
            "weather_type"  => "required",
            "forecast_date" => "required",
        ]);

        ForecastModel::create($request->all());
        return redirect()->back();
    }
}
