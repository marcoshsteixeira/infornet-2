<?php

/**
 * Interface para resposta HTTP
 */
interface ResponseInterface
{
    public function success(array $data, int $statusCode): void;
    public function error(string $message, array $errors, int $statusCode): void;
}
