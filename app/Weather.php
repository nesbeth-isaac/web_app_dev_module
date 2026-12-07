<?php

namespace App; 

use Illuminate\Support\Facades\Http;

class Weather {

private $apiKey; 

public function __construct($apiKey) {

    $this->apiKey = $apiKey;
}

public function getCurrentWeather() 
    {
$response = Http::get("https://api.openweathermap.org/data/2.5/weather?lat=51.5&lon=0.1&appid={$this->apiKey}&units=metric");
        return $response->json();


}
}


?> 
