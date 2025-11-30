<?php


namespace App\services;

use Illuminate\Support\Facades\Http;

class WeatherService
{


public function getForecast($city)
{

$response = Http::get("https://api.weatherapi.com/v1/forecast.json", [
    'key' => env("WEATHER_API_KEY"),
    'q' => $city,
    'aqi' => "no",
    'days' => 1,
]);
 
return $response->json();

}


public function getSunsetAndSunrise($city){


  $response = Http::get("https://api.weatherapi.com/v1/astronomy.json",
        [
            'key' => env('WEATHER_API_KEY'),
            'q' => $city,
            'aqi' => 'no',
            'days' => 1
        ]
    );

    return $response->json();


}

}
