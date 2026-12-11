<?php

declare(strict_types=1);

namespace Akira\Hetzner\Resources;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Server;
use Akira\Hetzner\Data\ServerFilter;
use Akira\Hetzner\Http\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;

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
}
