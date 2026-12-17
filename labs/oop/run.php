<?php

declare(strict_types=1);

require __DIR__ . '/TaskContract.php';
require __DIR__ . '/AbstractTask.php';
require __DIR__ . '/PersonalTask.php';
require __DIR__ . '/WorkTask.php';

use TaskFlow\Exemplo\PersonalTask;
use TaskFlow\Exemplo\TaskContract;
use TaskFlow\Exemplo\WorkTask;

function printTask(TaskContract $task): void
{
    echo $task->describe(), PHP_EOL;
}

$tasks = [
    new PersonalTask('Estudar interfaces'),
    new WorkTask('Revisar a API de tarefas'),
];

foreach ($tasks as $task) {
    printTask($task);
}
