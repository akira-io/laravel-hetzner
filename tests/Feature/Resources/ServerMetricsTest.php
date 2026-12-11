<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Metrics;
use Akira\Hetzner\Enums\MetricType;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\ServerResource;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function metricsResource(): ServerResource
{
    return new ServerResource(resolve(HetznerClientContract::class), new Paginator());
}

it('requests the metric types for the period', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('metrics'))]);

    $metrics = metricsResource()->metrics(
        42,
        [MetricType::Cpu, MetricType::Disk],
        CarbonImmutable::parse('2026-12-01T00:00:00Z'),
        CarbonImmutable::parse('2026-12-02T00:00:00Z'),
    );

    expect($metrics->step)->toBe(300);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers/42/metrics?type=cpu&type=disk&start=2026-12-01T00%3A00%3A00Z&end=2026-12-02T00%3A00%3A00Z');
});

it('sends the step only when given', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('metrics'))]);

    metricsResource()->metrics(42, [MetricType::Network], CarbonImmutable::parse('2026-12-01T00:00:00Z'), CarbonImmutable::parse('2026-12-02T00:00:00Z'), step: 300);

    Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'type=network&') && str_ends_with($request->url(), 'step=300'));
});

it('converts start and end to utc', function (string $local, string $utc): void {
    Http::fake(['*' => Http::response(hetznerFixture('metrics'))]);
    $start = CarbonImmutable::parse($local, 'Europe/Lisbon');

    metricsResource()->metrics(42, [MetricType::Cpu], $start, $start->addHour());

    Http::assertSent(fn (Request $request): bool => $request['start'] === $utc);
})->with([
    'winter' => ['2026-12-01 01:00:00', '2026-12-01T01:00:00Z'],
    'summer' => ['2026-07-01 01:00:00', '2026-07-01T00:00:00Z'],
]);

it('rejects an empty type list without calling the api', function (): void {
    Http::fake();

    expect(fn (): Metrics => metricsResource()->metrics(42, [], CarbonImmutable::now()->subHour(), CarbonImmutable::now()))
        ->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
});
