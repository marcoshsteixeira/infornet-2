<?php

/**
 * Interface para resposta HTTP (DIP e ISP)
 */
interface ResponseInterface
{
    public function success(array $data, int $statusCode): void;
    public function error(string $message, array $errors, int $statusCode): void;
}
