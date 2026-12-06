<?php

declare(strict_types=1);

namespace App\Messaging;

use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Exception\AMQPException;
use RuntimeException;
use Throwable;

class PurchasePublisher
{
    public function __construct(
        private RabbitMQConnection $rabbitMQConnection,
        private string $queueName,
    ) {}

    public function publish(array $purchase): void
    {
        $connection = $this->rabbitMQConnection->getConnection();
        $channel = $connection->channel();

        try {
            $channel->queue_declare($this->queueName, false, true, false, false);

            $message = new AMQPMessage(json_encode($purchase, JSON_THROW_ON_ERROR), [
                'content_type' => 'application/json',
                'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
            ]);
            
            $channel->basic_publish($message, '', $this->queueName);
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to publish purchase', 500);
        } finally {
            $channel->close();
            $connection->close();
        }
    }
}