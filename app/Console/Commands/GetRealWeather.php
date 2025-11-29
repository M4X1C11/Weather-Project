<?php

namespace App\Console\Commands;

use App\Models\CitiesModel;
use App\Models\ForecastModel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GetRealWeather extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:real-weather {city}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */



 public function handle()
    {
       
        $city = $this->argument('city');

$dbCity = CitiesModel::where(['name' => $city])->first();


if ($dbCity === null) {
    $dbCity = CitiesModel::create(['name' => $city]);
}





$response = Http::get("https://api.weatherapi.com/v1/forecast.json", [
    'key' => env("WEATHER_API_KEY"),
    'q' => $city,
    'aqi' => "no",
    'days' => 1,
]);




$jsonResponse = $response->json(); // "JSON" -> Assoc array
if (isset($jsonResponse['error'])) {
    $this->output->error($jsonResponse['error']['message']);
}




$forecastDate = $jsonResponse["forecast"]["forecastday"][0]["date"];
$temperature = $jsonResponse["forecast"]["forecastday"][0]["day"]["avgtemp_c"];
$weatherType = $jsonResponse["forecast"]["forecastday"][0]["day"]["condition"]["text"];
$probability = $jsonResponse["forecast"]["forecastday"][0]["day"]["daily_chance_of_rain"];

if ($dbCity->todaysForecast !== null) {
    $this->output->comment("Command finished");
    return;
}

$forecast = [
    "city_id"       => $dbCity->id,
    "temperature"   => $temperature,
    "forecast_date" => $forecastDate,
    "weather_type"  => $weatherType,
    "probability"   => $probability,
];


ForecastModel::create($forecast); 

$this->output->success("Vremenska prognoza za {$city} uspešno sačuvana.");

    }
}
