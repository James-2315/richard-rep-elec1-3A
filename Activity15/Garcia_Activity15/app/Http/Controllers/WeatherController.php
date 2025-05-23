<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function getWeather(Request $request)
    {
        $queryValues = array_values($request->query());   
        $city        = $queryValues[2] ?? 'London';      
        
        return $this->fetchCityWeather($city);
    }

    public function showCities(Request $request)
    {
        $cities = [
            $request->query('city1', 'London'),
            $request->query('city2', 'Manila'),
            $request->query('city3', 'New York'),
        ];

        $weatherData = collect($cities)->map(function ($city) {
            $raw = $this->fetchCityWeather($city);
            return $raw->getData(true);   
        });

        return view('weather.cities', compact('weatherData'));
    }

    private function fetchCityWeather(string $city)
    {
        $apiKey = env('OPENWEATHER_API_KEY');

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q'     => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        if ($response->successful()) {
            return response()->json([
                'city'        => $city,
                'temperature' => $response['main']['temp'],
                'description' => $response['weather'][0]['description'],
                'humidity'    => $response['main']['humidity'],
            ]);
        }

        return response()->json([
            'city'   => $city,
            'error'  => 'Could not fetch weather data',
        ], 400);
    }
}
