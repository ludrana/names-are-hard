<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\GraphDto;

class MindmapSaveService
{
    public function addGraphChanges(GraphDto $graphDto, ?array $nodes, ?array $edges): Graph
    {
        switch ($graphDto->action) {
            case 'add':
                if ($graphDto->node !== null) {
                    $nodes[] = $graphDto->node;
                }
                if ($graphDto->edge !== null) {
                    $edges[] = $graphDto->edge;
                }
                break;
            case 'delete':
                $id = $graphDto->node['id'] ?? null;
                $deletedNode = array_find_key($nodes ?? [], static fn(array $node) => $node['id'] === $id);
                if ($deletedNode !== null) {
                    unset($nodes[$deletedNode]);
                    $nodes = array_values($nodes);
                }

                $deletedEdges = array_map(
                    static fn(array $edge) => $edge['id'],
                    array_filter(
                        $edges ?? [],
                        static fn(array $edge) => ($edge['source'] === $id || $edge['target'] === $id)
                    )
                );
                foreach ($deletedEdges as $edge) {
                    unset($edges[$edge]);
                }
                $edges = array_values($edges);
                break;
            case 'edit':
                $id = $graphDto->node['id'] ?? null;
                $editedNode = array_find_key($nodes ?? [], static fn(array $node) => $node['id'] === $id);
                if ($editedNode !== null) {
                    $nodes[$editedNode] = $graphDto->node;
                }
                break;
        }

        return new Graph($nodes, $edges);
    }
}
