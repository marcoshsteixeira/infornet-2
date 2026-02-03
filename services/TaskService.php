<?php

require_once 'ValidatorInterface.php';
require_once 'SanitizerInterface.php';
require_once 'TaskRepositoryInterface.php';
require_once 'ValidationException.php';

/**
 * Service para lógica de negócio (SRP)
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
