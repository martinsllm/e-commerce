<?php

declare(strict_types=1);

namespace App\Controller;

use InvalidArgumentException;
use JsonException;
use App\Repositories\ProductIndex;

class SearchProductController
{
    public function __construct(
        private ProductIndex $productIndex,
    ) {}

    private function json(int $status, array $body): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($body, JSON_THROW_ON_ERROR);
    }

    public function search(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->json(405, [
                'error' => 'Method not allowed',
            ]);
            return;
        }

        try {
            $query = trim($_GET['query'] ?? '');

            $products = $this->productIndex->search($query);

            $this->json(200, [
                'products' => $products,
            ]);
        } catch (JsonException | InvalidArgumentException $e) {
            $this->json(422, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}