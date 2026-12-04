<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseManager;

class ProductIndex
{
    public function __construct(
        private DatabaseManager $databaseManager,
    ) {}

    public function create(string $productId, array $product): void
    {
        $elasticClient = $this->databaseManager->getConnection('elasticsearch');

        $elasticClient->index([
            'index' => 'products',
            'id' => $productId,
            'body' => [
                'id' => $productId,
                'name' => $product['name'],
            ],
        ]);
    }
}