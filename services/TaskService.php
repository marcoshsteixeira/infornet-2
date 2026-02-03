<?php

require_once './interfaces/ValidatorInterface.php';
require_once './interfaces/SanitizerInterface.php';
require_once './interfaces/TaskRepositoryInterface.php';
require_once './exceptions/ValidationException.php';

/**
 * Service para lógica de negócio
 * Responsabilidade: Orquestrar a criação de tarefas
 */
class TaskService
{
    private ValidatorInterface $validator;
    private SanitizerInterface $sanitizer;
    private TaskRepositoryInterface $repository;

    public function __construct(
        ValidatorInterface $validator,
        SanitizerInterface $sanitizer,
        TaskRepositoryInterface $repository
    ) {
        $this->validator = $validator;
        $this->sanitizer = $sanitizer;
        $this->repository = $repository;
    }

    public function createTask(array $data): array
    {
        $this->validator->validate($data);

        if ($this->validator->fails()) {
            throw new ValidationException($this->validator->getErrors());
        }

        $sanitizedData = $this->sanitizer->sanitize($data);
        
        return $this->repository->create($sanitizedData);
    }
}
