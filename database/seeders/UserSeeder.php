<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Faker\Factory;
use Illuminate\Support\Facades\Hash;




class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        // 1. Pitanje za iznos
        $amount = $this->command->getOutput()->ask('Koliko korisnika želite da napravite?', '500');
        
        // 2. Pitanje za lozinku
        $password = $this->command->getOutput()->ask('Koju šifru želite?', 'test1234');

        // 3. Validacija unosa (Ključno da bi progress bar radio!)
        $amountInt = (int) $amount;
        if ($amountInt <= 0) {
            $this->command->error('Broj korisnika mora biti 1 ili veći.');
            return; 
        }






// Domaci, dodao sam ovde jer se trazi ali sam dole ves ispisao da bude email jedinstven
//pa sam u CreateUserSeeder dodao ovo jer tamo rucno dodajemo korisnike


        // if (User::where('email', $email)->exists()) {
        //     $this->command->getOutput()->error("Greška: Korisnik sa email adresom '{$email}' već postoji!");
        //     return; // Prekini ako email već postoji
        // }












        // 4. Pokretanje Progres Bara (PRE petlje)
        $this->command->getOutput()->progressStart($amountInt);

        // 5. Ispravna inicijalizacija Faker-a
        // Koristimo puno ime klase da bismo izbegli greške sa Intelephense-om
        $faker = \Faker\Factory::create();

        // 6. Petlja
        for ($i = 0; $i < $amountInt; $i++) 
        {
            User::create([
                'name' => $faker->name,
                // Koristimo unique() i safeEmail da osiguramo jedinstvenost
                'email' => $faker->unique()->safeEmail,
                // Koristimo lozinku koju je korisnik uneo
                'password' => Hash::make($password) 
            ]);

            // 7. Unapređivanje progresa (unutar petlje)
            $this->command->getOutput()->progressAdvance();
        } 
        
        // 8. Završetak progresa (NAKON petlje, rešava grešku "The ProgressBar is not started")
        $this->command->getOutput()->progressFinish();
        
        $this->command->info("\nUspešno kreirano {$amountInt} korisnika.");
    }
}

