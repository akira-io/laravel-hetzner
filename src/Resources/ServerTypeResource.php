<?php

declare(strict_types=1);

namespace Akira\Hetzner\Resources;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\ServerType;
use Akira\Hetzner\Http\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;

final readonly class ServerTypeResource
{
    public function __construct(
        private HetznerClientContract $client,
        private Paginator $paginator,
    ) {}

    /**
     * @return LazyCollection<int, ServerType>
     */
    public function all(): LazyCollection
    {
        return $this->paginator->lazy($this->client, '/server_types', 'server_types', [], ServerType::fromArray(...));
    }

    public function find(int $id): ServerType
    {
        return ServerType::fromArray(Arr::array($this->client->get("/server_types/{$id}"), 'server_type'));
    }
}
