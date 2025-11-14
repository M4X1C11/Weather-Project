<?php

namespace Database\Seeders;

use App\Models\WeatherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserWeatherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $city = $this->command->getOutput()->ask(question: "Unesite ime grada");
    if($city == null)
    {
        $this->command->getOutput()->error("Niste uneli ime grada!");
    }
    //Done
    if (WeatherModel::where('city', $city)->exists()) {
            //  Ispis greške i prekid ako grad postoji
            $this->command->getOutput()->error("Greška: Podaci za grad '{$city}' već postoje u bazi! Molimo unesite drugi grad.");
            return; 
        } 

    $temperature = $this->command->getOutput()->ask(question: "Unesite temperaturu");
    if($temperature == null)
    {
        $this->command->getOutput()->error("Niste uneli temperaturu!");
    
    }
    $this->command->info("\nUspešno ste uneli podatke za {$city} sa temperaturom od {$temperature}°C.");
}
}
