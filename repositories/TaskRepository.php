<?php

require_once './interfaces/TaskRepositoryInterface.php';

/**
 * Repositório de tarefas
 * Responsabilidade: Apenas gerenciar persistência de tarefas
 */
class TaskRepository implements TaskRepositoryInterface
{
    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    public function create(array $data): array
    {
        $sql = "INSERT INTO tasks (title, description, completed, created_at, updated_at) 
                VALUES (:title, :description, :completed, NOW(), NOW())";

        $statement = $this->database->prepare($sql);
        
        $statement->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':completed' => 0
        ]);

        $taskId = (int) $this->database->lastInsertId();

        return $this->buildTaskArray($taskId, $data);
    }

    private function buildTaskArray(int $id, array $data): array
    {
        return [
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'],
            'completed' => false,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
    }
}
