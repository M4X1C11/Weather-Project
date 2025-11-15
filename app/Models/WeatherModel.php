<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherModel extends Model
{
 protected $table = "weather";

 protected $fillable = [
    'city', 'temperture'
 ];

 public function city() {

         return $this->hasOne(CitiesModel::class, "id", "city_id");

 }

}
