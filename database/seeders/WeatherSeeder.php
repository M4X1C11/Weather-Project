<?php

namespace Database\Seeders;

use App\Models\WeatherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WeatherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $prognoza = [
                    "Beograd" => 22,
                    "Novi Sad" => 24,
                    "Sarajevo" => 20,
                    "Zagreb" => 21,

            ];
            foreach ($prognoza as $city => $temperature)
            {
                    WeatherModel::create([

                        'city' => $city,
                        'temperature' => $temperature
                    ]);

            };
    }
}
