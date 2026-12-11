<?php

declare(strict_types=1);

use Akira\Hetzner\Data\Metrics;

it('hydrates the period and every time series', function (): void {
    $metrics = Metrics::fromArray(hetznerFixture('metrics')['metrics']);

    expect($metrics->start->toIso8601ZuluString())->toBe('2026-12-01T00:00:00Z')
        ->and($metrics->end->toIso8601ZuluString())->toBe('2026-12-02T00:00:00Z')
        ->and($metrics->step)->toBe(300)
        ->and($metrics->series->keys()->all())->toBe(['cpu', 'disk.0.iops.read', 'network.0.bandwidth.in']);
});

it('reads samples as timestamps and floats', function (): void {
    $metrics = Metrics::fromArray(hetznerFixture('metrics')['metrics']);
    $point = $metrics->series('disk.0.iops.read')?->points->first();

    expect($point?->value)->toBe(12.5)
        ->and($point?->at->getTimestamp())->toBe(1764547200)
        ->and($metrics->series('network.0.bandwidth.in')?->name)->toBe('network.0.bandwidth.in');
});

it('drops non numeric samples', function (): void {
    $cpu = Metrics::fromArray(hetznerFixture('metrics')['metrics'])->cpu();

    expect($cpu?->points->map(fn ($point): float => $point->value)->all())->toBe([4.75, 6.0]);
});

it('returns null for a series the response does not have', function (): void {
    $metrics = Metrics::fromArray(hetznerFixture('metrics')['metrics']);

    expect($metrics->series('disk.1.iops.read'))->toBeNull();
});
