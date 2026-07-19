<?php

namespace App\Services\Graph;

use App\Models\Installation;

abstract class AbstractReadinessStrategy implements InstallationReadinessStrategy
{
    /**
     * Profile identifier used in graph nodes, edges and summary.
     */
    abstract protected function profile(): string;

    /**
     * Build the aggregated readiness summary shared by every profile.
     *
     * @param  array<int, array<string, mixed>>  $nodes
     * @param  array<int, array<string, mixed>>  $edges
     * @return array<string, mixed>
     */
    protected function calculateSummary(Installation $installation, array $nodes, array $edges): array
    {
        $totalNodes = count($nodes);
        $greens = count(array_filter($nodes, fn (array $node) => $node['state'] === 'vert'));

        return [
            'installation' => $installation->code_installation,
            'profile' => $this->profile(),
            'total_nodes' => $totalNodes,
            'blockers' => count(array_filter($edges, fn (array $edge) => $edge['blocking'] === true)),
            'warnings' => count(array_filter($nodes, fn (array $node) => $node['state'] === 'jaune')),
            'completion_rate' => $totalNodes > 0 ? round(($greens / $totalNodes) * 100) : 0,
        ];
    }

    /**
     * Build an edge between two nodes.
     *
     * @return array<string, mixed>
     */
    protected function edge(
        string $source,
        string $target,
        string $relation,
        string $state,
        bool $blocking = false
    ): array {
        return [
            'source' => $source,
            'target' => $target,
            'relation' => $relation,
            'state' => $state,
            'blocking' => $blocking,
        ];
    }

    /**
     * Return the worst state among the given ones (rouge > jaune > vert).
     */
    protected function worstState(string ...$states): string
    {
        if (in_array('rouge', $states, true)) {
            return 'rouge';
        }

        if (in_array('jaune', $states, true)) {
            return 'jaune';
        }

        return 'vert';
    }
}
