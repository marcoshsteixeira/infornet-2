<?php

/**
 * Interface para validação de dados (DIP - Dependency Inversion Principle)
 */
interface ValidatorInterface
{
    public function validate(array $data): array;
    public function fails(): bool;
    public function getErrors(): array;
}
