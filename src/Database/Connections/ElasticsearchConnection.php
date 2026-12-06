<?php

declare(strict_types=1);

namespace App\Database\Connections;

use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\ClientBuilder;

class ElasticsearchConnection
{
    private Client $client;

    public function __construct(string $host)
    {
        $this->client = ClientBuilder::create()->setHosts([$host])->build();
    }

    public function getClient(): Client
    {
        return $this->client;
    }
}