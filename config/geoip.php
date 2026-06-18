<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Driver
    |--------------------------------------------------------------------------
    |
    | This option controls which driver will be used for retrieving the user's
    | location based on their IP address. The available drivers are "maxmind"
    | or "ipstack". You may choose whichever is best for your application.
    |
    */
    'driver' => 'maxmind',

    /*
    |--------------------------------------------------------------------------
    | MaxMind Database
    |--------------------------------------------------------------------------
    |
    | If you're using the MaxMind driver, you can configure the database file
    | path or the API key if you're using their online service.
    |
    */
    'maxmind' => [
        'database' => storage_path('app/geoip/GeoLite2-Country.mmdb'),
        'api' => [
            'user_id' => 'your-user-id',
            'license_key' => 'your-license-key',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IPStack API Key
    |--------------------------------------------------------------------------
    |
    | If you're using the ipstack driver, you can provide your API key here.
    |
    */
    'ipstack' => [
        'api_key' => 'your-api-key',
    ],
];

