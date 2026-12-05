<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;
use App\Controller\PurchaseProductController;
use App\Service\PurchaseProduct;
use App\Repositories\ProductRepository;
use App\Repositories\ProductGraph;
use App\Messaging\PurchasePublisher;
use App\Messaging\RabbitMQConnection;

$config = require_once __DIR__ . '/../config/database.php';
$rabbitMQConfig = require_once __DIR__ . '/../config/rabbitmq.php';
$databaseManager = new DatabaseManager($config);
$rabbitMQConnection = new RabbitMQConnection($rabbitMQConfig['rabbitmq']);

$productRepository = new ProductRepository($databaseManager, $config['mongodb']['database']);
$productGraph = new ProductGraph($databaseManager);
$purchasePublisher = new PurchasePublisher($rabbitMQConnection, 'purchase');
$purchaseProduct = new PurchaseProduct($productRepository, $productGraph, $purchasePublisher);
$purchaseProductController = new PurchaseProductController($purchaseProduct);

$purchaseProductController->purchase();