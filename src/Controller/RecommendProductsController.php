<?php

declare(strict_types=1);

namespace App\Controller;

use Throwable;
use App\Service\RecommendProducts;

class RecommendProductsController extends BaseController
{
    public function __construct(
        private RecommendProducts $recommendProducts,
    ) {}

    public function recommend(): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        try {
            $username = trim($_GET['username'] ?? '');

            $products = $this->recommendProducts->handle($username);

            $this->json(200, [
                'products' => $products,
            ]);
        } catch (Throwable $e) {
            $this->handleException($e);
        }
    }
}