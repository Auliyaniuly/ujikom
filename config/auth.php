<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'kasirs',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'kasirs',
        ],

        'kasir' => [ 
        'driver' => 'session',
        'provider' => 'kasirs',
    ],
    ],

    'providers' => [
        'kasirs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Kasir::class,
        ],
    ],

    'passwords' => [
        'kasirs' => [
            'provider' => 'kasirs',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
