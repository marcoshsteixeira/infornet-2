## Sobre o Projeto

Resposta para a segunda questão do teste técnico.
Segue abaixo algumas informações do que foi feito

## 🎯 Princípios SOLID Aplicados

### S - Single Responsibility Principle
Cada classe tem UMA responsabilidade:
- `TaskValidator` → apenas valida
- `InputSanitizer` → apenas sanitiza
- `TaskRepository` → apenas persiste
- `TaskService` → apenas orquestra
- `TaskController` → apenas coordena HTTP
- `JsonResponse` → apenas formata respostas

### O - Open/Closed Principle
Aberto para extensão via interfaces:
```php
// Pode criar novo validador sem modificar código existente
class StrictTaskValidator implements ValidatorInterface { }

// Usa naturalmente
$service = new TaskService(new StrictTaskValidator(), ...);
```

### L - Liskov Substitution Principle
Qualquer implementação de interface pode substituir outra:
```php
$validator1 = new TaskValidator();
$validator2 = new StrictTaskValidator();
// Ambos funcionam no mesmo lugar
```

### I - Interface Segregation Principle
Interfaces específicas por responsabilidade:
- `ValidatorInterface` → só validação
- `SanitizerInterface` → só sanitização
- `TaskRepositoryInterface` → só persistência
- `ResponseInterface` → só resposta HTTP

### D - Dependency Inversion Principle
Depende de abstrações (interfaces), não de implementações:
```php
class TaskController
{
    // Depende da interface, não da classe concreta
    private TaskService $taskService;
    private ResponseInterface $response;

    public function __construct(
        TaskService $taskService,
        ResponseInterface $response
    ) { }
}
```

---

## 🧹 Clean Code Aplicado

✅ **Nomes significativos**
- `createTask()` ao invés de `store()`
- `handleValidationError()` ao invés de `catch1()`
- `sanitizeString()` ao invés de `clean()`

✅ **Funções pequenas**
- Cada método faz uma coisa
- Máximo 10-15 linhas por método

✅ **Sem duplicação (DRY)**
- Método `send()` reutilizado
- Lógica centralizada

✅ **Tratamento de erros**
- Try-catch específico por tipo
- Exceções significativas
- Mensagens claras

✅ **Comentários úteis**
- Explicam "por quê", não "o quê"
- PHPDoc adequado

---

## 📁 Estrutura de Arquivos

```
task-api/
├── index.php                      # Ponto de entrada da aplicação
│
├── Interfaces/
│   ├── ValidatorInterface.php     # Interface para validadores
│   ├── SanitizerInterface.php     # Interface para sanitizadores
│   ├── TaskRepositoryInterface.php # Interface para repositórios
│   └── ResponseInterface.php      # Interface para respostas HTTP
│
├── Validators/
│   └── TaskValidator.php          # Implementação da validação de tarefas
│
├── Sanitizers/
│   └── InputSanitizer.php         # Implementação da sanitização
│
├── Repositories/
│   └── TaskRepository.php         # Implementação do repositório
│
├── Services/
│   └── TaskService.php            # Lógica de negócio
│
├── Controllers/
│   └── TaskController.php         # Controller HTTP
│
├── Responses/
│   └── JsonResponse.php           # Formatação de respostas JSON
│
└── Exceptions/
    └── ValidationException.php    # Exceção customizada