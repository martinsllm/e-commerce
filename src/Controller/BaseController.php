<?php 

declare(strict_types=1);

namespace App\Controller;

use InvalidArgumentException;
use JsonException;
use RuntimeException;
use Throwable;

abstract class BaseController
{
    protected function json(int $status, array $body): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($body, JSON_THROW_ON_ERROR);
    }

    protected function requireMethod(string $method): bool
    {
        if($_SERVER['REQUEST_METHOD'] !== $method) {
            $this->json(405, [
                'error' => 'Method not allowed',
            ]);
            return false;
        }
        return true;
    }

    protected function getJsonBody(): mixed
    {
        $data = file_get_contents('php://input');
        return json_decode($data, true, 512, JSON_THROW_ON_ERROR);
    }

    protected function handleException(Throwable $exception): void
    {
        if($exception instanceof JsonException || $exception instanceof InvalidArgumentException) {
            $this->json(422, [
                'error' => $exception->getMessage(),
            ]);
            return;
        }

        if($exception instanceof RuntimeException && $exception->getCode() === 404) {
            $this->json(404, [
                'error' => $exception->getMessage(),
            ]);
            return;
        }

        $this->json(500, [
            'error' => 'Internal server error',
        ]);
    }
}