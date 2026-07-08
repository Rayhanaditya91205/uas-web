<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use Config\Services;

class ExternalWeatherService
{
    protected $apiKey;
    protected $client;
    protected $baseUrl = 'https://api.openweathermap.org/data/2.5/weather';

    public function __construct()
    {
        $this->apiKey = env('weather.apiKey');
        $this->client = Services::curlrequest();
    }

    /**
     * Get weather for a specific city
     */
    public function getWeather(string $city)
    {
        if (empty($this->apiKey) || $this->apiKey === 'YOUR_OPENWEATHERMAP_API_KEY') {
            return [
                'error' => true,
                'message' => 'API Key is not configured in .env'
            ];
        }

        try {
            $response = $this->client->get($this->baseUrl, [
                'query' => [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                    'lang' => 'id'
                ],
                'http_errors' => false // Prevent throwing exceptions for 4xx/5xx to handle manually
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode === 200) {
                return [
                    'success' => true,
                    'data' => $body
                ];
            }

            return [
                'success' => false,
                'message' => $body['message'] ?? 'Gagal mengambil data cuaca.'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
}
