<?php

declare(strict_types=1);

return [
    'token' => env('HETZNER_TOKEN'),
    'base_url' => env('HETZNER_BASE_URL', 'https://api.hetzner.cloud/v1'),
    'timeout' => (int) env('HETZNER_TIMEOUT', 10),
    'connect_timeout' => (int) env('HETZNER_CONNECT_TIMEOUT', 5),
    'retry' => [
        'times' => (int) env('HETZNER_RETRY_TIMES', 2),
        'sleep_ms' => (int) env('HETZNER_RETRY_SLEEP_MS', 200),
    ],
];
