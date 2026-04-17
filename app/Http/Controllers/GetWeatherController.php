<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class GetWeatherController extends Controller
{
    public function getWeather(Request $request){
        $city = $request->city_name;
      $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
      'q' => $city,
      'appid' => env('OPENWEATHER_API_KEY')]);

        $weather =  $response["weather"][0]['main'];
        $description = $response['weather'][0]['description'];
        $name = $response['name'];

        $temperature_k = $response['main']['temp'];
        $temperature_c = floor($temperature_k  - 273.15) . "°C"; 

        $description = Str::title($description);

        
        return response()->json([
        'temperature' => $temperature_c,
        'weather condition' => $weather,
        'description' => $description,
        'city' => $name
        ]);
        
    }
}
