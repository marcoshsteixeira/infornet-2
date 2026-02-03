<?php

require_once './interfaces/ResponseInterface.php';

/**
 * Classe para gerenciar respostas JSON
 * Responsabilidade: Apenas formatar e enviar respostas HTTP
 */
class JsonResponse implements ResponseInterface
{
    public function success(array $data, int $statusCode = 200): void
    {
        $this->send([
            'success' => true,
            'message' => 'Operação realizada com sucesso',
            'data' => $data
        ], $statusCode);
    }

    public function error(string $message, array $errors = [], int $statusCode = 400): void
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        $this->send($response, $statusCode);
    }

    private function send(array $data, int $statusCode): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
