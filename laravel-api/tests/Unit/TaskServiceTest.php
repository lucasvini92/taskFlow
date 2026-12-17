<?php

namespace Tests\Unit;

use App\Contracts\TaskContract;
use App\Contracts\TaskRepository;
use App\Services\TaskService;
use App\Tasks\PersonalTask;
use App\Tasks\WorkTask;
use PHPUnit\Framework\TestCase;

class TaskServiceTest extends TestCase
{
    public function test_summaries_lists_each_task_description(): void
    {
        $service = new TaskService(new InMemoryTaskRepository([
            new PersonalTask('Estudar interfaces'),
            new WorkTask('Revisar a API de tarefas'),
        ]));

        $this->assertSame([
            '[pessoal] Estudar interfaces',
            '[trabalho] Revisar a API de tarefas',
        ], $service->summaries());
    }

    public function test_create_stores_the_task_through_the_repository(): void
    {
        $repository = new InMemoryTaskRepository();
        $service = new TaskService($repository);

        $description = $service->create('Ler o SQLite', 'trabalho', 1);

        $this->assertSame('[trabalho] Ler o SQLite', $description);
        $this->assertSame(['[trabalho] Ler o SQLite'], $service->summaries());
    }

    public function test_update_and_delete_go_through_the_repository(): void
    {
        $repository = new InMemoryTaskRepository([
            new PersonalTask('Antiga'),
        ]);
        $service = new TaskService($repository);

        $this->assertSame('[trabalho] Nova', $service->update(1, 'Nova', 'trabalho'));
        $this->assertSame(['[trabalho] Nova'], $service->summaries());

        $service->delete(1);
        $this->assertSame([], $service->summaries());
    }

    public function test_describe_calls_the_contract_instead_of_a_concrete_task(): void
    {
        $task = $this->createMock(TaskContract::class);
        $task->expects($this->once())
            ->method('describe')
            ->willReturn('[pessoal] Tarefa simulada');

        $description = (new TaskService(new InMemoryTaskRepository()))->describe($task);

        $this->assertSame('[pessoal] Tarefa simulada', $description);
    }
}

final class InMemoryTaskRepository implements TaskRepository
{
    /**
     * @param list<TaskContract> $tasks
     */
    public function __construct(private array $tasks = [])
    {
    }

    public function all(): array
    {
        return array_values($this->tasks);
    }

    public function add(string $title, string $category, int $userId): void
    {
        $this->tasks[] = match ($category) {
            'pessoal' => new PersonalTask($title),
            'trabalho' => new WorkTask($title),
        };
    }

    public function update(int $id, string $title, string $category): TaskContract
    {
        $index = $id - 1;
        $task = match ($category) {
            'pessoal' => new PersonalTask($title),
            'trabalho' => new WorkTask($title),
        };
        $this->tasks[$index] = $task;

        return $task;
    }

    public function delete(int $id): void
    {
        unset($this->tasks[$id - 1]);
        $this->tasks = array_values($this->tasks);
    }
}
