<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Carbon\CarbonImmutable;

final readonly class MetricPoint
{
    public function __construct(
        public CarbonImmutable $at,
        public float $value,
    ) {}
}
