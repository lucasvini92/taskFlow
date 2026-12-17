<?php

namespace Tests\Unit;

use App\Tasks\PersonalTask;
use App\Tasks\WorkTask;
use PHPUnit\Framework\TestCase;

class TaskHierarchyTest extends TestCase
{
    public function test_personal_task_describes_itself_with_its_category(): void
    {
        $task = new PersonalTask('Estudar interfaces');

        $this->assertSame('[pessoal] Estudar interfaces', $task->describe());
    }

    public function test_work_task_describes_itself_with_its_category(): void
    {
        $task = new WorkTask('Revisar a API de tarefas');

        $this->assertSame('[trabalho] Revisar a API de tarefas', $task->describe());
    }
}
