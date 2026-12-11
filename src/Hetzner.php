<?php

declare(strict_types=1);

namespace Akira\Hetzner;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\RateLimit;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\ActionResource;
use Akira\Hetzner\Resources\LocationResource;
use Akira\Hetzner\Resources\ServerResource;
use Akira\Hetzner\Resources\ServerTypeResource;
use SensitiveParameter;

final readonly class Hetzner
{
    public function __construct(
        private HetznerClientContract $client,
        private Paginator $paginator,
    ) {}

    public function withToken(#[SensitiveParameter] string $token): self
    {
        return new self($this->client->withToken($token), $this->paginator);
    }

    public function servers(): ServerResource
    {
        return new ServerResource($this->client, $this->paginator);
    }

    public function serverTypes(): ServerTypeResource
    {
        return new ServerTypeResource($this->client, $this->paginator);
    }

    public function locations(): LocationResource
    {
        return new LocationResource($this->client, $this->paginator);
    }

    public function actions(): ActionResource
    {
        return new ActionResource($this->client);
    }

    public function rateLimit(): ?RateLimit
    {
        return $this->client->rateLimit();
    }
}
