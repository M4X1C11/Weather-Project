<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GetRealWeather extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:real-weather';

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
        $url = 'https://reqres.in/api/users?page=2';
        $response = Http::get($url);

        // $response->body() -> to string oblika dobili nazad
        $jsonResponse = $response->body();

        // $jsonResponse = json_decode($jsonResponse, associative: true); // JSON -> Assoc Array
        dd(json_decode($jsonResponse, true));
    }
}
