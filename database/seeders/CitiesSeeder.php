<?php

namespace Database\Seeders;

use App\Models\CitiesModel;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    // Kreira instancu Faker generatora
    $faker = Factory::create();

    // Petlja koja se izvršava 100 puta (od 0 do 99)
    for ($i = 0; $i < 100; $i++) {
        
        // Kreira novi CitiesModel unos u bazu
        CitiesModel::create([
            // Postavlja 'name' kolonu na nasumično generisano ime grada
            "name" => $faker->city
        ]);
    }
}
}
