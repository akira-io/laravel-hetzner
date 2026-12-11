<?php

declare(strict_types=1);

use Akira\Hetzner\Http\HetznerClient;
use Akira\Hetzner\Http\Paginator;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function pageOf(array $ids, ?int $nextPage): array
{
    return [
        'servers' => array_map(fn (int $id): array => ['id' => $id], $ids),
        'meta' => ['pagination' => ['page' => 1, 'per_page' => 50, 'next_page' => $nextPage]],
    ];
}

function lazyServerIds(array $query = []): array
{
    $client = new HetznerClient('test-token', 'https://api.hetzner.cloud/v1', 10, 5, 0, 0);

    return new Paginator()
        ->lazy($client, '/servers', 'servers', $query, fn (array $server): mixed => $server['id'])
        ->all();
}

it('follows next_page until it is null', function (): void {
    Http::fakeSequence()->push(pageOf([1, 2], 2))->push(pageOf([3], null));

    expect(lazyServerIds())->toBe([1, 2, 3]);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?page=1&per_page=50');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?page=2&per_page=50');
});

it('returns an empty collection with a single request', function (): void {
    Http::fake(['*' => Http::response(pageOf([], null))]);

    expect(lazyServerIds())->toBe([]);
    Http::assertSentCount(1);
});

it('stops when the response has no pagination meta', function (): void {
    Http::fake(['*' => Http::response(['servers' => [['id' => 7]]])]);

    expect(lazyServerIds())->toBe([7]);
    Http::assertSentCount(1);
});

it('does not request anything until iterated', function (): void {
    Http::fake();
    $client = new HetznerClient('test-token', 'https://api.hetzner.cloud/v1', 10, 5, 0, 0);

    new Paginator()->lazy($client, '/servers', 'servers', [], fn (array $server): array => $server);

    Http::assertNothingSent();
});

it('keeps caller filters on every page', function (): void {
    Http::fakeSequence()->push(pageOf([1], 2))->push(pageOf([2], null));

    lazyServerIds(['label_selector' => 'env=prod']);

    Http::assertSentCount(2);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?label_selector=env%3Dprod&page=2&per_page=50');
});

it('stops when next_page does not move forward', function (): void {
    Http::fake(['*' => Http::response(pageOf([1], 1))]);

    expect(lazyServerIds())->toBe([1]);
    Http::assertSentCount(1);
});
