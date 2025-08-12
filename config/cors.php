<?php

return [
    'paths' => ['api/*'],  // важно указать пути API

    'allowed_methods' => ['*'], // или ['GET', 'POST', 'OPTIONS', ...]

    'allowed_origins' => ['http://localhost:5173'], // адрес фронтенда

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];

