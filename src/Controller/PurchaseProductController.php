<?php

declare(strict_types=1);

namespace App\Controller;

use Throwable;
use App\Service\PurchaseProduct;

class PurchaseProductController extends BaseController
{
    public function __construct(
        private PurchaseProduct $purchaseProduct,
    ) {}

    public function purchase(): void
    {
        if (!$this->requireMethod('POST')) {
            return;
        }

        try {
            $purchase = $this->getJsonBody();

            $this->purchaseProduct->handle($purchase);

            $this->json(200, [
                'message' => 'Product purchased successfully!',
            ]);
        } catch (Throwable $e) {
            $this->handleException($e);
        }
    }
}