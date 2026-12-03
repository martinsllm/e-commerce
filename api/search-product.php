<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DatabaseManager;

$config = require_once __DIR__ . '/../config/database.php';

$databaseManager = new DatabaseManager($config);

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed',
    ]);

    exit;
}

try {
    $query = trim($_GET['query'] ?? '');

    $searchQuery = $query === ''
        ? ['match_all' => new stdClass()]
        : ['match' => ['name' => $query]];

    $elasticClient = $databaseManager->getConnection('elasticsearch');

    $result = $elasticClient->search([
        'index' => 'products',
        'body' => [
            'query' => $searchQuery,
        ],
    ]);

    echo json_encode([
        'products' => array_map(function ($hit) {
            return $hit['_source'];
        }, $result['hits']['hits']),
    ]);
} catch (JsonException | InvalidArgumentException $e) {
    http_response_code(422);

    echo json_encode([
        'error' => $e->getMessage(),
    ]);
}