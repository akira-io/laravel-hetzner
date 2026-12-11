<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\Location;
use Akira\Hetzner\Exceptions\NotFoundException;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\LocationResource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function locationResource(): LocationResource
{
    return new LocationResource(resolve(HetznerClientContract::class), new Paginator());
}

it('lists every location', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('locations', [hetznerFixture('location')['location']]))]);

    $locations = locationResource()->all()->all();

    expect($locations)->toHaveCount(1)
        ->and($locations[0])->toBeInstanceOf(Location::class)
        ->and($locations[0]->name)->toBe('fsn1');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/locations?page=1&per_page=50');
});

it('finds a location by id', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('location'))]);

    expect(locationResource()->find(42)->city)->toBe('Falkenstein');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/locations/42');
});

it('throws when the location does not exist', function (): void {
    Http::fake(['*' => Http::response(['error' => ['code' => 'not_found', 'message' => 'location not found']], 404)]);

    expect(fn (): Location => locationResource()->find(999))->toThrow(NotFoundException::class, 'location not found');
});
