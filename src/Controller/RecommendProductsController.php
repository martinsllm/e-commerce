<?php

declare(strict_types=1);

namespace App\Controller;

use JsonException;
use InvalidArgumentException;
use App\Service\RecommendProducts;

class RecommendProductsController
{
    public function __construct(
        private RecommendProducts $recommendProducts,
    ) {}

    private function json(int $status, array $body): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($body, JSON_THROW_ON_ERROR);
    }

    public function recommend(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->json(405, [
                'error' => 'Method not allowed',
            ]);
            return;
        }

        try {
            $username = trim($_GET['username'] ?? '');

            $products = $this->recommendProducts->handle($username);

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