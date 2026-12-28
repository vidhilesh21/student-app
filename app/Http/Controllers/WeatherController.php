<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->input('city', 'Nagpur');
        $weather = null;
        $error = null;

        $geo = Http::get('https://geocoding-api.open-meteo.com/v1/search', [
            'name' => $city,
            'count' => 1,
        ])->json();

        if (!empty($geo['results'][0])) {
            $place = $geo['results'][0];
            $res = Http::get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $place['latitude'],
                'longitude' => $place['longitude'],
                'current_weather' => true,
                'hourly' => 'relative_humidity_2m',
            ])->json();
            $weather = [
                'city' => $place['name'] . ', ' . ($place['country'] ?? ''),
                'temp' => $res['current_weather']['temperature'] ?? null,
                'feels' => $res['current_weather']['temperature'] ?? null,
                'humidity' => $res['hourly']['relative_humidity_2m'][0] ?? null,
                'wind' => $res['current_weather']['windspeed'] ?? null,
                'code' => $res['current_weather']['weathercode'] ?? null,
            ];
        } else {
            $error = 'City not found. Try another city.';
        }

        return view('weather', compact('weather', 'city', 'error'));
    }
}