<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final readonly class Metrics
{
    /**
     * @param  Collection<string, TimeSeries>  $series
     */
    public function __construct(
        public CarbonImmutable $start,
        public CarbonImmutable $end,
        public int $step,
        public Collection $series,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $metrics = new Fluent($data);

        return new self(
            CarbonImmutable::parse($metrics->string('start')->toString()),
            CarbonImmutable::parse($metrics->string('end')->toString()),
            $metrics->integer('step'),
            $metrics->collect('time_series')->mapWithKeys(
                fn (mixed $series, int|string $name): array => [(string) $name => TimeSeries::fromArray((string) $name, Arr::wrap($series))],
            ),
        );
    }

    public function cpu(): ?TimeSeries
    {
        return $this->series('cpu');
    }

    public function series(string $name): ?TimeSeries
    {
        return $this->series->get($name);
    }
}
