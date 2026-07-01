<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Forecasting Service Configuration
    |--------------------------------------------------------------------------
    | URL and settings for the Python FastAPI ML prediction service.
    */
    'forecasting' => [
        'url' => env('FORECAST_SERVICE_URL', 'http://127.0.0.1:8001'),
        'risk_threshold' => env('FORECAST_RISK_THRESHOLD', 0.7),
        'timeout' => 30, // seconds
    ],
];
