<?php

// Только отличия от стандартных настроек. Остальные Octane берёт из своего файла
// vendor/laravel/octane/config/octane.php: нужную строку скопируйте оттуда сюда

return [

    'server' => env('OCTANE_SERVER', 'swoole'),

    'swoole' => [
        'options' => [
            // Наибольший размер запроса: 20 МБ вместо стандартных 10
            'package_max_length' => 20 * 1024 * 1024,
        ],
    ],

];
