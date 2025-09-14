<?php

declare(strict_types=1);

namespace App\Service;

class Graph
{
    public function __construct(
        public readonly ?array $nodes,
        public readonly ?array $edges,
    )
    {
    }
}
