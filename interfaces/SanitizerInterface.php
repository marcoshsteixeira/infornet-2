<?php

/**
 * Interface para sanitização (DIP)
 */
interface SanitizerInterface
{
    public function sanitize(array $data): array;
}
