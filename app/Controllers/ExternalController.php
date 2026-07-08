<?php

namespace App\Controllers;

use App\Libraries\ExternalWeatherService;

class ExternalController extends BaseController
{
    public function weather()
    {
        $weatherService = new ExternalWeatherService();
        $city = $this->request->getGet('city') ?? env('weather.city') ?? 'Jakarta';
        
        $weatherData = $weatherService->getWeather($city);

        $data = [
            'title' => 'Informasi Cuaca',
            'weather' => $weatherData,
            'city' => $city
        ];

        return view('external/weather', $data);
    }
}
