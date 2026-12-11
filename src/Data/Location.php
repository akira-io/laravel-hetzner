<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class Location
{
    public function __construct(
        public int $id,
        public string $name,
        public string $description,
        public string $country,
        public string $city,
        public float $latitude,
        public float $longitude,
        public string $networkZone,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $location = new Fluent($data);

        return new self(
            $location->integer('id'),
            $location->string('name')->toString(),
            $location->string('description')->toString(),
            $location->string('country')->toString(),
            $location->string('city')->toString(),
            $location->float('latitude'),
            $location->float('longitude'),
            $location->string('network_zone')->toString(),
        );
    }
}
