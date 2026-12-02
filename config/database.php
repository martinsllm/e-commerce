<?php

declare(strict_types=1);

$env = parse_ini_file(__DIR__ . '/../.env');

return [
    'mongodb' => [
        'uri' => $env['MONGO_URI'],
        'database' => $env['MONGO_DATABASE'],
    ],
    'elasticsearch' => [
        'host' => $env['ELASTICSEARCH_HOST'],
    ],
    'neo4j' => [
        'uri' => $env['NEO4J_URI'],
        'username' => $env['NEO4J_USERNAME'],
        'password' => $env['NEO4J_PASSWORD'],
    ],
];