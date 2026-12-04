<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseManager;

class ProductGraph
{
    public function __construct(
        private DatabaseManager $databaseManager
    ) {}

    public function create(string $productId, array $product): void
    {
        $neo4jClient = $this->databaseManager->getConnection('neo4j');

        $neo4jClient->run(
        'CREATE (p:Product {id: $id, name: $name})',
        [
            'id' => $productId,
            'name' => $product['name'],
        ]);
    }
}