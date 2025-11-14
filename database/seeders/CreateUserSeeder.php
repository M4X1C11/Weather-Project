<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        // 1. Prikupljanje i validacija E-MAIL ADRESE
        $email = $this->command->getOutput()->ask(question: "Koju email adresu želite da registrujete?");
        if ($email == null)
        {
            $this->command->getOutput()->error("Niste uneli email adresu!");
            return; // Prekini ako nedostaje
        }
             
//dodao ovde jer u UserSeeder koristim Unique()

        if (User::where('email', $email)->exists()) {
            $this->command->getOutput()->error("Greška: Korisnik sa email adresom '{$email}' već postoji!");
            return; // Prekini ako email već postoji
        }


        // 2. Prikupljanje i validacija LOZINKE
        $password = $this->command->getOutput()->ask(question: "Koju lozinku želite da stavite za nalog?");
        if ($password == null)
        {
            $this->command->getOutput()->error("Niste uneli lozinku!");
            return; // Prekini ako nedostaje
        }

        // 3. Prikupljanje i validacija KORISNIČKOG IMENA
        $userName = $this->command->getOutput()->ask(question: "Koje korisničko ime želite da postavite?");
        if ($userName == null)
        {
            $this->command->getOutput()->error("Niste uneli korisničko ime!");
            return; // Prekini ako nedostaje
        }
        
        // 4. KREIRANJE KORISNIKA
        User::create([
            'name' => $userName,
            'email' => $email,
            // Lozinka se MORA heširati pre upisivanja u bazu
            'password' => Hash::make($password)
        ]);

        // 5. Poruka o uspehu
        $this->command->info("\nUspešno kreiran korisnik: {$userName} ({$email})!");
    }
}
