<?php

declare(strict_types=1);

namespace Akira\Hetzner\Contracts;

use Akira\Hetzner\Data\RateLimit;

interface HetznerClientContract
{
    /**
     * @param  array<string, scalar|list<scalar>>  $query
     * @return array<array-key, mixed>
     */
    public function get(string $path, array $query = []): array;

    public function withToken(string $token): static;

    public function rateLimit(): ?RateLimit;
}
