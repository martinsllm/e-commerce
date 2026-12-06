<?php

declare(strict_types=1);

namespace App\Service;

use App\Repositories\ProductRepository;
use App\Repositories\ProductIndex;
use App\Repositories\ProductGraph;
use InvalidArgumentException;

class CreateProduct
{
    public function __construct(
        private ProductRepository $productRepository,
        private ProductIndex $productIndex,
        private ProductGraph $productGraph,
    ) {}

    public function handle(mixed $product): void
    {
        if(!is_array($product)) {
            throw new InvalidArgumentException('Invalid product data');
        }

        if(!isset($product['name']) || !is_string($product['name']) || trim($product['name']) === '') {
            throw new InvalidArgumentException('The field "name" is required and must be a non-empty string');
        }

        $productId = $this->productRepository->create($product);

        $this->productIndex->create($productId, $product);

        $this->productGraph->create($productId, $product);

    }
}