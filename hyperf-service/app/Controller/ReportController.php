<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\TaskReportService;

class ReportController extends AbstractController
{
    public function __construct(private TaskReportService $reports)
    {
    }

    /**
     * @return array{count: int, tasks: list<string>}
     */
    public function tasks(): array
    {
        return $this->reports->build();
    }
}
