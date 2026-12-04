<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;
use App\Repositories\ProductIndex;
use App\Controller\SearchProductController;

$config = require_once __DIR__ . '/../config/database.php';
$databaseManager = new DatabaseManager($config);

$productIndex = new ProductIndex($databaseManager);
$searchProductController = new SearchProductController($productIndex);
    
$searchProductController->search();