<?php

/**
 * Exceção customizada para validação (Clean Code - Exceções significativas)
 */
class ValidationException extends Exception
{
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct('Dados inválidos', 422);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
