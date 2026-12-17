<?php

declare(strict_types=1);

namespace App\Tasks;

use App\Contracts\AbstractTask;

final class PersonalTask extends AbstractTask
{
    public function category(): string
    {
        return 'pessoal';
    }
}
