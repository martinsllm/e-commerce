<?php

declare(strict_types=1);

namespace App\Database\Connections;

use Laudis\Neo4j\Client;
use Laudis\Neo4j\ClientBuilder;
use Laudis\Neo4j\Authentication\Authenticate;

class Neo4jConnection
{
    private Client $client;

    public function __construct(string $uri, string $username, string $password)
    {
        $this->client = ClientBuilder::create()
            ->withDriver('bolt', $uri, Authenticate::basic($username, $password))
            ->build();
    }

    public function getClient(): Client
    {
        return $this->client;
    }
}