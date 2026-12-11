<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Server;
use Akira\Hetzner\Data\ServerFilter;
use Akira\Hetzner\Enums\ServerStatus;
use Akira\Hetzner\Exceptions\UnauthorizedException;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\ServerResource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function serverResource(): ServerResource
{
    return new ServerResource(resolve(HetznerClientContract::class), new Paginator());
}

it('lists every server without filters', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('servers', [hetznerFixture('server')['server']]))]);

    $servers = serverResource()->all()->all();

    expect($servers)->toHaveCount(1)
        ->and($servers[0]->status)->toBe(ServerStatus::Running);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?page=1&per_page=50');
});

it('sends the filters as query parameters', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('servers', []))]);

    serverResource()->all(new ServerFilter(
        name: 'web-1',
        labelSelector: 'env=prod',
        status: [ServerStatus::Running, ServerStatus::Off],
        sort: ['name:asc', 'id:desc'],
    ))->all();

    Http::assertSent(fn (Request $request): bool => $request->data() === [
        'name' => 'web-1',
        'label_selector' => 'env=prod',
        'status' => 'running,off',
        'sort' => 'name:asc,id:desc',
        'page' => 1,
        'per_page' => 50,
    ]);
});

it('omits empty filters', function (): void {
    expect(new ServerFilter()->toQuery())->toBe([]);
});

it('finds a server by id', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('server'))]);

    expect(serverResource()->find(42)->name)->toBe('my-resource');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers/42');
});

it('throws when the token is rejected', function (): void {
    Http::fake(['*' => Http::response(['error' => ['code' => 'unauthorized', 'message' => 'unable to authenticate']], 401)]);

    expect(fn (): Server => serverResource()->find(42))->toThrow(UnauthorizedException::class);
});
