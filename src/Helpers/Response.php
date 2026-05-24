<?php

namespace App\Helpers;

class Response
{
    public static function success(mixed $data, string $message = 'Operação realizada com sucesso.', int $statusCode = 200): void
    {
        self::send([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $statusCode);
    }

    public static function created(mixed $data, string $message = 'Recurso criado com sucesso.'): void
    {
        self::send([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], 201);
    }

    public static function error(string $message, int $statusCode = 400, mixed $errors = null): void
    {
        $body = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $body['errors'] = $errors;
        }

        self::send($body, $statusCode);
    }

    public static function notFound(string $message = 'Recurso não encontrado.'): void
    {
        self::error($message, 404);
    }

    public static function noContent(): void
    {
        http_response_code(204);
        exit;
    }

    public static function serverError(string $message = 'Erro interno no servidor.'): void
    {
        self::error($message, 500);
    }

    private static function send(array $body, int $statusCode): void
    {
        http_response_code($statusCode);
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
