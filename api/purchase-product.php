<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;
use App\Controller\PurchaseProductController;
use App\Service\PurchaseProduct;
use App\Repositories\ProductRepository;
use App\Repositories\ProductGraph;

$config = require_once __DIR__ . '/../config/database.php';
$databaseManager = new DatabaseManager($config);

$productRepository = new ProductRepository($databaseManager, $config['mongodb']['database']);
$productGraph = new ProductGraph($databaseManager);
$purchaseProduct = new PurchaseProduct($productRepository, $productGraph);
$purchaseProductController = new PurchaseProductController($purchaseProduct);

$purchaseProductController->purchase();