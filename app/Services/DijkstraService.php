<?php

namespace App\Services;

class DijkstraService
{
    public function findShortestPath(array $graph, string $startNode, string $endNode): array
    {
        $distances = [];
        $prev = [];
        $pq = [];

        foreach (array_keys($graph) as $node) {
            $distances[$node] = INF;
            $prev[$node] = null;
            $pq[$node] = $distances[$node];
        }

        if (! isset($graph[$startNode]) || ! isset($graph[$endNode])) {
            return ['path' => [], 'distance' => 0];
        }

        $distances[$startNode] = 0;
        $pq[$startNode] = 0;

        while (! empty($pq)) {
            asort($pq);
            $currentNode = key($pq);
            unset($pq[$currentNode]);

            if ($currentNode === $endNode) {
                break;
            }

            foreach ($graph[$currentNode] ?? [] as $neighbor => $weight) {
                if (array_key_exists($neighbor, $pq)) {
                    $alt = $distances[$currentNode] + $weight;
                    if ($alt < $distances[$neighbor]) {
                        $distances[$neighbor] = $alt;
                        $prev[$neighbor] = $currentNode;
                        $pq[$neighbor] = $alt;
                    }
                }
            }
        }

        $path = [];
        $curr = $endNode;
        while ($curr !== null) {
            array_unshift($path, $curr);
            $curr = $prev[$curr];
        }

        return [
            'path' => $path,
            'distance' => $distances[$endNode] === INF ? 0 : $distances[$endNode],
        ];
    }
}
