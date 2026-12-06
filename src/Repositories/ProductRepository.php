<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseManager;
use InvalidArgumentException;
use MongoDB\BSON\ObjectId;

class ProductRepository
{
    public function __construct(
        private DatabaseManager $databaseManager,
        private string $databaseName,
    ) {}

    public function find(string $productId): array
    {
        $mongoClient = $this->databaseManager->getConnection('mongodb');

        $collection = $mongoClient
            ->selectDatabase($this->databaseName)
            ->selectCollection('products');

        try {
            $objectId = new ObjectId($productId);
        } catch (InvalidArgumentException) {
            return [];
        }

        $result = $collection->findOne(['_id' => $objectId]);

        return $result ? (array) $result : [];
    }

    public function create(array $product): string
    {
        $mongoClient = $this->databaseManager->getConnection('mongodb');

        $collection = $mongoClient
            ->selectDatabase($this->databaseName)
            ->selectCollection('products');

        $result = $collection->insertOne($product);

        $productId = (string) $result->getInsertedId();

        return $productId;
    }
}