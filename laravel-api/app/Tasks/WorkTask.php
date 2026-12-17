<?php

declare(strict_types=1);

namespace App\Tasks;

use App\Contracts\AbstractTask;

final class WorkTask extends AbstractTask
{
    public function category(): string
    {
        return 'trabalho';
    }
}
