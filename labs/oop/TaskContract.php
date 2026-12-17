<?php

declare(strict_types=1);

namespace TaskFlow\Exemplo;

interface TaskContract
{
    public function describe(): string;
}
