<?php   

declare(strict_types=1);

namespace App\Service;

use InvalidArgumentException;
use RuntimeException;
use App\Repositories\ProductRepository;
use App\Repositories\ProductGraph;
use App\Messaging\PurchasePublisher;

class PurchaseProduct
{
    public function __construct(
        private ProductRepository $productRepository,
        private ProductGraph $productGraph,
        private PurchasePublisher $purchasePublisher,
    ) {}

    public function handle(mixed $purchase): void
    {
        if(!is_array($purchase)) {
            throw new InvalidArgumentException('Invalid purchase data');
        }

        if(!isset($purchase['product_id']) || !is_string($purchase['product_id']) || trim($purchase['product_id']) === '') {
            throw new InvalidArgumentException('The field "product_id" is required and must be a non-empty string');
        }

        if(!isset($purchase['username']) || !is_string($purchase['username']) || trim($purchase['username']) === '') {
            throw new InvalidArgumentException('The field "username" is required and must be a non-empty string');
        }

        $product = $this->productRepository->find($purchase['product_id']);

        if(empty($product)) {
            throw new RuntimeException('Product not found', 404);
        }

        $result = $this->productGraph->purchase($purchase);

        if(!$result) {
            throw new RuntimeException('User not found', 404);
        }

        $this->purchasePublisher->publish($purchase);

    }
}