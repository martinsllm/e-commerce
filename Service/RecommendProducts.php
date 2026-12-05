<?php

declare(strict_types=1);

namespace App\Service;

use InvalidArgumentException;
use App\Repositories\ProductGraph;

class RecommendProducts
{
    public function __construct(
        private ProductGraph $productGraph,
    ) {}

    public function handle(string $username): array
    {
        if(trim($username) === '') {
            throw new InvalidArgumentException('The field "username" is required and must be a non-empty string');
        }

        $products = $this->productGraph->recommend($username);

        return array_map(function($product) {
            return [
                'id' => $product['id'],
                'name' => $product['name'],
            ];
        }, $products);
    }
}