<?php

declare(strict_types=1);

namespace App\Controller;

use Throwable;
use App\Repositories\ProductIndex;

class SearchProductController extends BaseController
{
    public function __construct(
        private ProductIndex $productIndex,
    ) {}

    public function search(): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        try {
            $query = trim($_GET['query'] ?? '');

            $products = $this->productIndex->search($query);

            $this->json(200, [
                'products' => $products,
            ]);
        } catch (Throwable $e) {
            $this->handleException($e);
        }
    }
}