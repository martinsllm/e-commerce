<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;

$config = require_once __DIR__ . '/../config/database.php';

$databaseManager = new DatabaseManager($config);

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed',
    ]);

    exit;
}

try {
    $data = file_get_contents('php://input');

    $product = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

    if(!is_array($product)) {
        throw new InvalidArgumentException('Invalid product data');
    }

    if(!isset($product['name']) || !is_string($product['name']) || trim($product['name']) === '') {
        throw new InvalidArgumentException('The field "name" is required and must be a non-empty string');
    }

    $mongoClient = $databaseManager->getConnection('mongodb');

    $collection = $mongoClient
        ->selectDatabase($config['mongodb']['database'])
        ->selectCollection('products');

    $result = $collection->insertOne($product);

    $productId = (string) $result->getInsertedId();

    $elasticClient = $databaseManager->getConnection('elasticsearch');

    $elasticClient->index([
        'index' => 'products',
        'id' => $productId,
        'body' => [
            'id' => $productId,
            'name' => $product['name'],
        ],
    ]);

    $neo4jClient = $databaseManager->getConnection('neo4j');

    $neo4jClient->run(
        'CREATE (p:Product {id: $id, name: $name})',
        [
            'id' => $productId,
            'name' => $product['name'],
        ]
    );

    echo json_encode([
        'message' => 'Product created successfully'
    ]);

    
} catch (JsonException | InvalidArgumentException $e) {
    http_response_code(422);

    echo json_encode([
        'message' => $e->getMessage(),
    ]);
}
