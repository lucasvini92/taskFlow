<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\TaskContract;
use App\Contracts\TaskRepository;
use App\Models\Task;
use App\Tasks\PersonalTask;
use App\Tasks\WorkTask;
use InvalidArgumentException;

class EloquentTaskRepository implements TaskRepository
{
    public function all(): array
    {
        return Task::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Task $task): TaskContract => $this->toDomain($task))
            ->all();
    }

    public function add(string $title, string $category, int $userId): void
    {
        Task::query()->create([
            'title' => $title,
            'category' => $category,
            'user_id' => $userId,
        ]);
    }

    public function update(int $id, string $title, string $category): TaskContract
    {
        $task = Task::query()->findOrFail($id);
        $task->fill([
            'title' => $title,
            'category' => $category,
        ]);
        $task->save();

        return $this->toDomain($task->refresh());
    }

    public function delete(int $id): void
    {
        Task::query()->findOrFail($id)->delete();
    }

    private function toDomain(Task $task): TaskContract
    {
        return match ($task->category) {
            'pessoal' => new PersonalTask($task->title),
            'trabalho' => new WorkTask($task->title),
            default => throw new InvalidArgumentException("Categoria desconhecida: {$task->category}"),
        };
    }
}
