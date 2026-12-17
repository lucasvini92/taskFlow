<?php

declare(strict_types=1);

namespace App\Contracts;

interface TaskRepository
{
    /**
     * @return list<TaskContract>
     */
    public function all(): array;

    public function add(string $title, string $category, int $userId): void;

    public function update(int $id, string $title, string $category): TaskContract;

    public function delete(int $id): void;
}
