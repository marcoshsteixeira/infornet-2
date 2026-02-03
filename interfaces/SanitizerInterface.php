<?php

/**
 * Interface para sanitização
 */
interface SanitizerInterface
{
    public function sanitize(array $data): array;
}
