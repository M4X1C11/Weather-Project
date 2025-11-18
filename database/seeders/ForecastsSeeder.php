<?php

namespace Database\Seeders;

use App\Models\CitiesModel;
use App\Models\ForecastModel;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForecastsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
{
    $cities = CitiesModel::all();

    foreach ($cities as $city) {
        
        for ($i = 0; $i < 5; $i++) {

            $weatherType = ForecastModel::WEATHERS[rand(0, 3)]; 
            $probability = null;

            if ($weatherType == "rainy" || $weatherType == "snowy") {
                $probability = rand(1, 100);
            }

$temperature = null;
switch ($weatherType) {
    case "sunny":
        $temperature = rand(5, 50);
        break;
    case "cloudy":
        $temperature = rand(-50, 15); // Pretpostavljena korekcija: rand(-50, 15) mi se čini previše široko za oblacno
        break;
    case "rainy":
        $temperature = rand(-10, 30); // Pretpostavljena korekcija: rand(-10, 30) mi se cini logičnije od (-10, 50)
        break;
    case "snowy":
        $temperature = rand(-50, 1);
        break;
}


                  ForecastModel::create([
                "city_id"       => $city->id,
                "temperature"   =>  $temperature, 
                "forecast_date" => Carbon::now()->addDays(rand(1,30)),
                "weather_type"  => $weatherType,
                "probability"   => $probability
            ]);


        }
    }
}

}
