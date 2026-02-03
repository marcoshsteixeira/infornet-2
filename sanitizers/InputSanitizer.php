<?php

require_once 'SanitizerInterface.php';

/**
 * Sanitizador de inputs (SRP)
 * Responsabilidade: Apenas limpar e sanitizar dados
 */
class InputSanitizer implements SanitizerInterface
{
    public function sanitize(array $data): array
    {
        $sanitized = [];

        if (isset($data['title'])) {
            $sanitized['title'] = $this->sanitizeString($data['title']);
        }

        if (isset($data['description'])) {
            $sanitized['description'] = $this->sanitizeString($data['description']);
        }

        return $sanitized;
    }

    private function sanitizeString(string $value): string
    {
        $trimmed = trim($value);
        return htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8');
    }
}
