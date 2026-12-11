<?php

declare(strict_types=1);

namespace Akira\Hetzner\Resources;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Location;
use Akira\Hetzner\Http\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;

final readonly class LocationResource
{
    public function __construct(
        private HetznerClientContract $client,
        private Paginator $paginator,
    ) {}

    /**
     * @return LazyCollection<int, Location>
     */
    public function all(): LazyCollection
    {
        return $this->paginator->lazy($this->client, '/locations', 'locations', [], Location::fromArray(...));
    }

    public function find(int $id): Location
    {
        return Location::fromArray(Arr::array($this->client->get("/locations/{$id}"), 'location'));
    }
}
