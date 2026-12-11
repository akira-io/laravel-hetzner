<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final readonly class ServerType
{
    /**
     * @param  Collection<int, ServerTypePrice>  $prices
     * @param  Collection<int, string>  $locations
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $description,
        public int $cores,
        public float $memory,
        public int $disk,
        public string $storageType,
        public string $cpuType,
        public string $architecture,
        public ?string $category,
        public Collection $prices,
        public Collection $locations,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $serverType = new Fluent($data);

        return new self(
            $serverType->integer('id'),
            $serverType->string('name')->toString(),
            $serverType->string('description')->toString(),
            $serverType->integer('cores'),
            $serverType->float('memory'),
            $serverType->integer('disk'),
            $serverType->string('storage_type')->toString(),
            $serverType->string('cpu_type')->toString(),
            $serverType->string('architecture')->toString(),
            $serverType->filled('category') ? $serverType->string('category')->toString() : null,
            $serverType->collect('prices')
                ->map(fn (mixed $price): ServerTypePrice => ServerTypePrice::fromArray(Arr::wrap($price)))
                ->values(),
            $serverType->collect('locations')
                ->map(fn (mixed $location): Fluent => new Fluent(Arr::wrap($location)))
                ->reject(fn (Fluent $location): bool => $location->get('available') === false)
                ->map(fn (Fluent $location): string => $location->string('name')->toString())
                ->values(),
        );
    }
}
