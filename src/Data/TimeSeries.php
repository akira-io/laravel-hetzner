<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final readonly class TimeSeries
{
    /**
     * @param  Collection<int, MetricPoint>  $points
     */
    public function __construct(
        public string $name,
        public Collection $points,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(string $name, array $data): self
    {
        $points = new Fluent($data)->collect('values')
            ->map(fn (mixed $sample): array => array_values(Arr::wrap($sample)))
            ->filter(fn (array $sample): bool => is_numeric($sample[0] ?? null) && is_numeric($sample[1] ?? null))
            ->map(fn (array $sample): MetricPoint => new MetricPoint(
                CarbonImmutable::createFromTimestamp((float) $sample[0]),
                (float) $sample[1],
            ))
            ->values();

        return new self($name, $points);
    }
}
