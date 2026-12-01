<?php

declare(strict_types=1);

namespace App\Database\Connections;

use MongoDB\Client;

class MongoDBConnection
{
    private Client $client;

    public function __construct(string $uri)
    {
        $this->client = new Client($uri);
    }

    public function getClient(): Client
    {
        return $this->client;
    }
}