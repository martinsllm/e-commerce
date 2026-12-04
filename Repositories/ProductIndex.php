<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseManager;
use stdClass;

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

    public function search(string $query): array
    {
        $elasticClient = $this->databaseManager->getConnection('elasticsearch');

        $searchQuery = $query === ''
            ? ['match_all' => new stdClass()]
            : ['match' => ['name' => $query]];

        $result = $elasticClient->search([
            'index' => 'products',
            'body' => [
                'query' => $searchQuery,
            ],
        ]);

        return array_map(function ($hit) {
            return $hit['_source'];
        }, $result['hits']['hits']);
    }
}