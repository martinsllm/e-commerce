<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;
use App\Controller\RecommendProductsController;
use App\Service\RecommendProducts;
use App\Repositories\ProductGraph;

$config = require_once __DIR__ . '/../config/database.php';
$databaseManager = new DatabaseManager($config);

$productGraph = new ProductGraph($databaseManager);
$recommendProducts = new RecommendProducts($productGraph);
$recommendProductsController = new RecommendProductsController($recommendProducts);

$recommendProductsController->recommend();