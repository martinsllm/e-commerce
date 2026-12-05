<?php

declare(strict_types=1);

$env = parse_ini_file(__DIR__ . '/../.env');

return [
    'rabbitmq' => [
        'host' => $env['RABBITMQ_HOST'],
        'port' => (int) $env['RABBITMQ_PORT'],
        'user' => $env['RABBITMQ_USER'],
        'password' => $env['RABBITMQ_PASSWORD'],
    ],
];