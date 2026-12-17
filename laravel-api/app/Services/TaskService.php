<?php

namespace App\Services;

use App\Contracts\TaskContract;
use App\Contracts\TaskRepository;
use App\Tasks\PersonalTask;
use App\Tasks\WorkTask;
use InvalidArgumentException;

class TaskService
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    /**
     * @return list<string>
     */
    public function summaries(): array
    {
        return array_map(
            fn (TaskContract $task): string => $this->describe($task),
            $this->tasks->all(),
        );
    }

    public function create(string $title, string $category, int $userId): string
    {
        $task = $this->make($title, $category);
        $this->tasks->add($title, $category, $userId);

        return $this->describe($task);
    }

    public function update(int $id, string $title, string $category): string
    {
        return $this->describe($this->tasks->update($id, $title, $category));
    }

    public function delete(int $id): void
    {
        $this->tasks->delete($id);
    }

    public function describe(TaskContract $task): string
    {
        return $task->describe();
    }

    private function make(string $title, string $category): TaskContract
    {
        return match ($category) {
            'pessoal' => new PersonalTask($title),
            'trabalho' => new WorkTask($title),
            default => throw new InvalidArgumentException("Categoria desconhecida: {$category}"),
        };
    }
}
