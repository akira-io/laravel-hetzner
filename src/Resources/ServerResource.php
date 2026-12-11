<?php

declare(strict_types=1);

namespace Akira\Hetzner\Resources;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Action;
use Akira\Hetzner\Data\Metrics;
use Akira\Hetzner\Data\Server;
use Akira\Hetzner\Data\ServerFilter;
use Akira\Hetzner\Enums\ActionStatus;
use Akira\Hetzner\Enums\MetricType;
use Akira\Hetzner\Http\Paginator;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;
use InvalidArgumentException;

final readonly class ServerResource
{
    public function __construct(
        private HetznerClientContract $client,
        private Paginator $paginator,
    ) {}

    /**
     * @return LazyCollection<int, Server>
     */
    public function all(?ServerFilter $filter = null): LazyCollection
    {
        $query = $filter?->toQuery() ?? [];

        return $this->paginator->lazy($this->client, '/servers', 'servers', $query, Server::fromArray(...));
    }

    public function find(int $id): Server
    {
        return Server::fromArray(Arr::array($this->client->get("/servers/{$id}"), 'server'));
    }

    /**
     * @param  array<int, MetricType>  $types
     */
    public function metrics(int $id, array $types, CarbonInterface $start, CarbonInterface $end, ?int $step = null): Metrics
    {
        throw_if($types === [], InvalidArgumentException::class, 'At least one metric type is required.');

        $query = array_filter([
            'type' => array_values(array_map(fn (MetricType $type): string => $type->value, $types)),
            'start' => CarbonImmutable::instance($start)->utc()->toIso8601ZuluString(),
            'end' => CarbonImmutable::instance($end)->utc()->toIso8601ZuluString(),
            'step' => $step,
        ], fn (string|int|array|null $value): bool => $value !== null);

        return Metrics::fromArray(Arr::array($this->client->get("/servers/{$id}/metrics", $query), 'metrics'));
    }

    /**
     * @param  array<int, ActionStatus>  $status
     * @param  array<int, string>  $sort
     * @return LazyCollection<int, Action>
     */
    public function actions(int $id, array $status = [], array $sort = []): LazyCollection
    {
        $query = array_filter([
            'status' => array_values(array_map(fn (ActionStatus $actionStatus): string => $actionStatus->value, $status)),
            'sort' => array_values($sort),
        ], filled(...));

        return $this->paginator->lazy($this->client, "/servers/{$id}/actions", 'actions', $query, Action::fromArray(...));
    }
}
