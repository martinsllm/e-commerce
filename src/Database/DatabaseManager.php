<?php   

declare(strict_types=1);

namespace App\Database;

use App\Database\Connections\MongoDBConnection;
use App\Database\Connections\ElasticsearchConnection;
use App\Database\Connections\Neo4jConnection;

use InvalidArgumentException;

class DatabaseManager
{
    private array $connections = [];

    public function __construct(
        private array $config
    ) {}

    public function getConnection(string $name): mixed
    {
        if (isset($this->connections[$name])) {
            return $this->connections[$name];
        }

        $connection = match ($name) {
            'mongodb' => new MongoDBConnection(
                $this->config['mongodb']['uri']
            ),

            'elasticsearch' => new ElasticsearchConnection(
                $this->config['elasticsearch']['host']
            ),

            'neo4j' => new Neo4jConnection(
                $this->config['neo4j']['uri'],
                $this->config['neo4j']['username'],
                $this->config['neo4j']['password']
            ),

            default => throw new InvalidArgumentException(
                "Banco de dados não suportado: {$name}"
            )
        };

        $this->connections[$name] = $connection->getClient();

        return $this->connections[$name];
    }
}