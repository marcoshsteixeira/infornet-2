<?php

/**
 * Interface para repositório (DIP e ISP - Interface Segregation)
 */
interface TaskRepositoryInterface
{
    public function create(array $data): array;
}
