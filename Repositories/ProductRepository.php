<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseManager;

class ProductRepository
{
    public function __construct(
        private DatabaseManager $databaseManager,
        private string $databaseName,
    ) {}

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