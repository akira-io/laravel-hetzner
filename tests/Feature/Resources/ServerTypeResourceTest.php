<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\ServerType;
use Akira\Hetzner\Exceptions\NotFoundException;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\ServerTypeResource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function serverTypeResource(): ServerTypeResource
{
    return new ServerTypeResource(resolve(HetznerClientContract::class), new Paginator());
}

it('lists every server type', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('server_types', [hetznerFixture('server_type')['server_type']]))]);

    $serverTypes = serverTypeResource()->all()->all();

    expect($serverTypes)->toHaveCount(1)
        ->and($serverTypes[0]->name)->toBe('cpx22');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/server_types?page=1&per_page=50');
});

it('finds a server type by id', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('server_type'))]);

    expect(serverTypeResource()->find(1)->cores)->toBe(2);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/server_types/1');
});

it('throws when the server type does not exist', function (): void {
    Http::fake(['*' => Http::response(['error' => ['code' => 'not_found', 'message' => 'server type not found']], 404)]);

    expect(fn (): ServerType => serverTypeResource()->find(999))->toThrow(NotFoundException::class);
});
