<?php

declare(strict_types=1);

namespace App\Controller;

use InvalidArgumentException;
use JsonException;
use App\Service\CreateProduct;

class CreateProductController
{
    public function __construct(
        private CreateProduct $createProduct,
    ) {}

    private function json(int $status, array $body): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($body, JSON_THROW_ON_ERROR);
    }

    public function store(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(405, [
                'error' => 'Method not allowed',
            ]);
            return;
        }

        try {
            $data = file_get_contents('php://input');

            $product = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

            $this->createProduct->handle($product);

            $this->json(200, [
                'message' => 'Product created successfully!',
            ]);
        } catch (JsonException | InvalidArgumentException $e) {
            $this->json(422, [
                'error' => $e->getMessage(),
            ]);
            return;
        }
    }
}