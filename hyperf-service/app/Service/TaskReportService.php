<?php

declare(strict_types=1);

namespace App\Service;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Guzzle\ClientFactory;
use RuntimeException;

class TaskReportService
{
    public function __construct(
        private ClientFactory $clientFactory,
        private ConfigInterface $config,
    ) {
    }

    /**
     * @return array{count: int, tasks: list<string>}
     */
    public function build(): array
    {
        $tasks = $this->fetchTasks();

        return [
            'count' => count($tasks),
            'tasks' => $tasks,
        ];
    }

    /**
     * @return list<string>
     */
    private function fetchTasks(): array
    {
        try {
            $response = $this->client()->get($this->tasksUrl());
        } catch (GuzzleException $exception) {
            throw new RuntimeException(
                'Não foi possível consultar a API do Laravel: ' . $exception->getMessage(),
                0,
                $exception,
            );
        }

        $decoded = json_decode((string) $response->getBody(), true);

        if (! is_array($decoded) || array_filter($decoded, fn ($task) => ! is_string($task)) !== []) {
            throw new RuntimeException('A API do Laravel não devolveu uma lista de tarefas.');
        }

        return array_values($decoded);
    }

    private function client(): ClientInterface
    {
        return $this->clientFactory->create([
            'timeout' => 5,
        ]);
    }

    private function tasksUrl(): string
    {
        return rtrim((string) $this->config->get('laravel_api.base_uri'), '/') . '/api/tasks';
    }
}
