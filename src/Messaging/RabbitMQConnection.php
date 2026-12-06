<?php

declare(strict_types=1);

namespace App\Messaging;

use PhpAmqpLib\Connection\AMQPStreamConnection;

class RabbitMQConnection
{
    private ?AMQPStreamConnection $connection = null;

    public function __construct(
        private array $config,
    ) {
        
    }

    public function getConnection(): AMQPStreamConnection
    {
        if ($this->connection === null || !$this->connection->isConnected()) {
            $this->connection = new AMQPStreamConnection(
                $this->config['host'],
                $this->config['port'],
                $this->config['user'],
                $this->config['password']
            );
        }
        
        return $this->connection;
    }
    
}