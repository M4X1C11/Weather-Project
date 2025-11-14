<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ForecastController extends Controller
{
  public function index($city)
  {

     // Unutar funkcije index($city)
$forecasts = [
    "Beograd" => [22, 24, 25, 20, 18],
    "Sarajevo" => [20, 24, 22, 22, 25],
];

$city=strtolower($city);
if(!array_key_exists($city, $forecasts)) {
    // $key = "Beograd" => $forecasts pristupiti "Beograd"
    die("Ovaj grad ne postoji!");
}
  }
}
