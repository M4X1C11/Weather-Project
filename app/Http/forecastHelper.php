<?php 

namespace App\Http;


class forecastHelper 
{

    public static function getIconByWeatherType($type)
{
    $type = strtolower($type);
    if($type == "rainy")
    {
        $icon = "fa-cloud-rain";
    }
    else if($type == "snowy")
    {
        $icon = "fa-snowflake";
    }
    else if($type == "cloudy")
    {
        $icon = "fa-cloud";
    }
    else
    {
 
        $icon = "fa-sun";
    }

    return $icon;
}

        public static function  getColorByTemperature($temperature)
{

 
    if($temperature < 0)
    {
        $boja = "lightblue";
    }
    else if($temperature >= 0 && $temperature < 15)
    {
        $boja = "blue";
    }
    else if($temperature >= 15 && $temperature < 25)
    {
        $boja = "green";
    }
    else
    {
        $boja = "red";
    }
return $boja;
}





}