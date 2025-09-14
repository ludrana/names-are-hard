<?php

declare(strict_types=1);

namespace App\Dto;

class GraphDto
{
    public string $action;
    public ?array $node = null;
    public ?array $edge = null;
}
