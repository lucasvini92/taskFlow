<?php

declare(strict_types=1);

namespace TaskFlow\Exemplo;

final class WorkTask extends AbstractTask
{
    public function category(): string
    {
        return 'trabalho';
    }
}
