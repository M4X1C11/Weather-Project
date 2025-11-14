<?php

namespace Database\Seeders;

use App\Models\CitiesModel;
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
    // 1. Dohvatanje svih gradova iz CitiesModel tabele
    $cities = CitiesModel::all(); 

    // 2. Iteracija kroz kolekciju gradova
    foreach ($cities as $city) {
        
        // 3. Provera da li već postoji unos vremena za taj grad
        $userWeather = WeatherModel::where('city_id', '=', $city->id)->first(); 

        // 4. Provera da li $userWeather nije null (tj. ako već postoji unos)
        if ($userWeather !== null) {
            
            // Ispisuje grešku u terminalu i preskače trenutnu iteraciju
            $this->command->getOutput()->error("Ovaj grad vec postoji!"); 
            continue; 
        }

        // 5. Kreiranje novog unosa vremena
        WeatherModel::create([
            // Postavlja 'city' kolonu na ID trenutnog grada
            'city_id' => $city->id, 
            // Postavlja 'temperature' na nasumičnu vrednost između 10 i 30
            'temperature' => rand(10, 30) 
        ]);
    }
} 


        
   
  
}
