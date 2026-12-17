<?php

declare(strict_types=1);

namespace TaskFlow\Exemplo;

final class PersonalTask extends AbstractTask
{
    public function category(): string
    {
        return 'pessoal';
    }
}
