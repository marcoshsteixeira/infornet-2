<?php

require_once 'ValidatorInterface.php';

/**
 * Validador de tarefas (SRP - Single Responsibility Principle)
 * Responsabilidade: Apenas validar dados de tarefas
 */
class TaskValidator implements ValidatorInterface
{
    private array $errors = [];

    public function validate(array $data): array
    {
        $this->errors = [];
        
        $this->validateTitle($data);
        $this->validateDescription($data);
        
        return $this->errors;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    private function validateTitle(array $data): void
    {
        if (!isset($data['title']) || empty(trim($data['title']))) {
            $this->errors['title'] = 'O título é obrigatório';
            return;
        }

        $titleLength = strlen($data['title']);
        
        if ($titleLength < 3) {
            $this->errors['title'] = 'O título deve ter no mínimo 3 caracteres';
        }
        
        if ($titleLength > 255) {
            $this->errors['title'] = 'O título deve ter no máximo 255 caracteres';
        }
    }

    private function validateDescription(array $data): void
    {
        if (!isset($data['description']) || empty(trim($data['description']))) {
            $this->errors['description'] = 'A descrição é obrigatória';
            return;
        }

        $descriptionLength = strlen($data['description']);
        
        if ($descriptionLength < 10) {
            $this->errors['description'] = 'A descrição deve ter no mínimo 10 caracteres';
        }
        
        if ($descriptionLength > 1000) {
            $this->errors['description'] = 'A descrição deve ter no máximo 1000 caracteres';
        }
    }
}
