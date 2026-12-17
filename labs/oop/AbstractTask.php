<?php

declare(strict_types=1);

namespace TaskFlow\Exemplo;

abstract class AbstractTask implements TaskContract
{
    public function __construct(
        protected readonly string $title,
    ) {
    }

    abstract public function category(): string;

    public function describe(): string
    {
        return sprintf('[%s] %s', $this->category(), $this->title);
    }
}
