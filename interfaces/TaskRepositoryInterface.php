<?php

/**
 * Interface para repositório
 */
interface TaskRepositoryInterface
{
    public function create(array $data): array;
}
