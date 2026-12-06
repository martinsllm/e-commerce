<?php

declare(strict_types=1);

namespace App\Controller;

use InvalidArgumentException;
use JsonException;
use RuntimeException;
use App\Service\PurchaseProduct;

class PurchaseProductController
{
    public function __construct(
        private PurchaseProduct $purchaseProduct,
    ) {}

    private function json(int $status, array $body): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($body, JSON_THROW_ON_ERROR);
    }

    public function purchase(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(405, [
                'error' => 'Method not allowed',
            ]);
            return;
        }

        try {
            $data = file_get_contents('php://input');

            $purchase = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

            $this->purchaseProduct->handle($purchase);

            $this->json(200, [
                'message' => 'Product purchased successfully!',
            ]);
        } catch (JsonException | InvalidArgumentException $e) {
            $this->json(422, [
                'error' => $e->getMessage(),
            ]);
            return;
        } catch (RuntimeException $e) {
            if($e->getCode() === 404) {
                $this->json(404, [
                    'error' => $e->getMessage(),
                ]);
            } else {
                $this->json(500, [
                    'error' => 'Internal server error',
                ]);
            }
            return;
        }
    }
}