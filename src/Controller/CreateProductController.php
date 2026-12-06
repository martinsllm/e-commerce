<?php

declare(strict_types=1);

namespace App\Controller;

use Throwable;
use App\Service\CreateProduct;

class CreateProductController extends BaseController
{
    public function __construct(
        private CreateProduct $createProduct,
    ) {}

    public function store(): void
    {
        if (!$this->requireMethod('POST')) {
            return;
        }

        try {
            $product = $this->getJsonBody();

            $this->createProduct->handle($product);

            $this->json(200, [
                'message' => 'Product created successfully!',
            ]);
        } catch (Throwable $e) {
            $this->handleException($e);
        }
    }
}