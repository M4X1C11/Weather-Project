<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-command {city}';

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
        // $response = Http::get("https://reqres.in/api/users/2");
        // dd($response->json());


// $response = Http::get("https://api.weatherapi.com/v1/current.json", [
//     'key' => "debb9e2079f94aa5b4e101728252811",
//     'q' => $city,
//     'aqi' => "no"
// ]); 
$response = Http::get("https://api.weatherapi.com/v1/forecast.json", [
    'key' => env("WEATHER_API_KEY"),
    'q' => $this->argument('city'),
    'aqi' => "no",
    'days' => 1,
]);

dd($response->body());


$jsonResponse = $response->json(); // "JSON" -> Assoc array
if (isset($jsonResponse['error'])) {
    $this->output->error($jsonResponse['error']['message']);
}
    }
}
