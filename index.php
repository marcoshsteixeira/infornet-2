<?php

// Carrega todas as dependências
require_once 'interfaces/ValidatorInterface.php';
require_once 'validators/TaskValidator.php';
require_once 'interfaces/SanitizerInterface.php';
require_once 'sanitizers/InputSanitizer.php';
require_once 'interfaces/TaskRepositoryInterface.php';
require_once 'repositories/TaskRepository.php';
require_once 'exceptions/ValidationException.php';
require_once 'services/TaskService.php';
require_once 'interfaces/ResponseInterface.php';
require_once 'responses/JsonResponse.php';
require_once 'controllers/TaskController.php';

// Configuração do banco de dados
$pdo = new PDO(
    'mysql:host=localhost;dbname=task_api;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

// Injeção de dependências (DIP em ação)
$validator = new TaskValidator();
$sanitizer = new InputSanitizer();
$repository = new TaskRepository($pdo);
$taskService = new TaskService($validator, $sanitizer, $repository);
$response = new JsonResponse();

// Controller com todas as dependências injetadas
$controller = new TaskController($taskService, $response);

// Execução
$controller->createTask();
