<?php

namespace App\Controllers;

use App\Helpers\Response;

abstract class Controller
{
    protected function getRequestBody(): array
    {
        $raw = file_get_contents('php://input');

        if (empty($raw)) {
            return [];
        }

        $data = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Response::error('Corpo da requisição inválido. Envie um JSON válido.', 400);
        }

        return $data ?? [];
    }

    protected function getIdFromPath(string $pathSegment): int
    {
        $id = filter_var($pathSegment, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Response::error("ID inválido: '{$pathSegment}'. Deve ser um inteiro positivo.", 400);
        }

        return (int) $id;
    }

    protected function getMethod(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }
}
