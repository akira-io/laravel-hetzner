<?php

declare(strict_types=1);

namespace Akira\Hetzner\Resources;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Action;
use Illuminate\Support\Arr;

final readonly class ActionResource
{
    public function __construct(
        private HetznerClientContract $client,
    ) {}

    public function find(int $id): Action
    {
        return Action::fromArray(Arr::array($this->client->get("/actions/{$id}"), 'action'));
    }
}
