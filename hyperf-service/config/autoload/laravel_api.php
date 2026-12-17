<?php

declare(strict_types=1);

use function Hyperf\Support\env;

return [
    'base_uri' => env('LARAVEL_API_URL', 'http://host.docker.internal:8000'),
];
