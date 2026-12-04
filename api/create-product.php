<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;
use App\Controller\CreateProductController;
use App\Service\CreateProduct;
use App\Repositories\ProductRepository;
use App\Repositories\ProductIndex;
use App\Repositories\ProductGraph;

$config = require_once __DIR__ . '/../config/database.php';

$databaseManager = new DatabaseManager($config);

$productRepository = new ProductRepository($databaseManager, $config['mongodb']['database']);
$productIndex = new ProductIndex($databaseManager);
$productGraph = new ProductGraph($databaseManager);
$createProduct = new CreateProduct($productRepository, $productIndex, $productGraph);

try {
    $createProductController = new CreateProductController($createProduct);
    $createProductController->store();
} catch (JsonException | InvalidArgumentException $e) {
    http_response_code(422);

    echo json_encode([
        'message' => $e->getMessage(),
    ]);
}
