<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WeatherController extends Controller
{
   public function index(){

            $prognoza = [
                    "Beograd" => 22,
                    "Novi Sad" => 24,
                    "Sarajevo" => 20,
                    "Zagreb" => 21,

            ];

            return view("weather", compact("prognoza"));
   }
}
