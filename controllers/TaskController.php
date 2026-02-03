<?php

require_once 'TaskService.php';
require_once 'ResponseInterface.php';
require_once 'ValidationException.php';

/**
 * Controller refatorado (SRP e DIP)
 * Responsabilidade: Apenas coordenar requisição e resposta
 * 
 * Aplica SOLID:
 * - SRP: Cada classe tem uma única responsabilidade
 * - OCP: Aberto para extensão (novas validações via ValidatorInterface)
 * - LSP: Pode substituir implementações pelas interfaces
 * - ISP: Interfaces segregadas por responsabilidade
 * - DIP: Depende de abstrações (interfaces), não de implementações
 * 
 * Aplica Clean Code:
 * - Nomes significativos (createTask, não store)
 * - Métodos pequenos e focados
 * - Tratamento de erros explícito
 * - Sem código duplicado
 * - Injeção de dependências
 */
class TaskController
{
    private TaskService $taskService;
    private ResponseInterface $response;

    public function __construct(TaskService $taskService, ResponseInterface $response)
    {
        $this->taskService = $taskService;
        $this->response = $response;
    }

    /**
     * Cria uma nova tarefa
     * 
     * Clean Code: Nome do método descreve exatamente o que faz
     * SOLID: Delega responsabilidades para classes especializadas
     */
    public function createTask(): void
    {
        try {
            $requestData = $this->getRequestData();
            $task = $this->taskService->createTask($requestData);
            $this->response->success($task, 201);
            
        } catch (ValidationException $exception) {
            $this->handleValidationError($exception);
            
        } catch (PDOException $exception) {
            $this->handleDatabaseError($exception);
            
        } catch (Exception $exception) {
            $this->handleGenericError($exception);
        }
    }

    private function getRequestData(): array
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('JSON inválido na requisição');
        }

        return $data ?? [];
    }

    private function handleValidationError(ValidationException $exception): void
    {
        $this->response->error(
            'Os dados fornecidos são inválidos',
            $exception->getErrors(),
            422
        );
    }

    private function handleDatabaseError(PDOException $exception): void
    {
        $this->response->error(
            'Erro ao processar a requisição',
            ['database' => 'Erro ao salvar no banco de dados'],
            500
        );
    }

    private function handleGenericError(Exception $exception): void
    {
        $this->response->error(
            'Erro interno do servidor',
            ['error' => $exception->getMessage()],
            500
        );
    }
}
