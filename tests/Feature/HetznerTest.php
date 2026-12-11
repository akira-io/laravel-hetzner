<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Facades\Hetzner as HetznerFacade;
use Akira\Hetzner\Hetzner;
use Akira\Hetzner\Http\HetznerClient;
use Akira\Hetzner\Resources\ActionResource;
use Akira\Hetzner\Resources\LocationResource;
use Akira\Hetzner\Resources\ServerResource;
use Akira\Hetzner\Resources\ServerTypeResource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('resolves one shared instance behind the facade', function (): void {
    expect(HetznerFacade::getFacadeRoot())->toBeInstanceOf(Hetzner::class)
        ->and(resolve(Hetzner::class))->toBe(resolve(Hetzner::class));
});

it('exposes every resource', function (): void {
    $hetzner = resolve(Hetzner::class);

    expect($hetzner->servers())->toBeInstanceOf(ServerResource::class)
        ->and($hetzner->serverTypes())->toBeInstanceOf(ServerTypeResource::class)
        ->and($hetzner->locations())->toBeInstanceOf(LocationResource::class)
        ->and($hetzner->actions())->toBeInstanceOf(ActionResource::class);
});

it('sends requests with the token given at runtime', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('server'))]);

    HetznerFacade::withToken('company-b-token')->servers()->find(42);

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer company-b-token'));
});

it('leaves the shared instance on the configured token', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('server'))]);

    $scoped = HetznerFacade::withToken('company-b-token');
    HetznerFacade::servers()->find(42);

    expect($scoped)->not->toBe(HetznerFacade::getFacadeRoot());
    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token'));
});

it('keeps the rate limit per token', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('server'), 200, [
        'RateLimit-Limit' => '3600',
        'RateLimit-Remaining' => '3599',
        'RateLimit-Reset' => '1764547200',
    ])]);

    $scoped = HetznerFacade::withToken('company-b-token');
    $scoped->servers()->find(42);

    expect($scoped->rateLimit()?->remaining)->toBe(3599)
        ->and(HetznerFacade::rateLimit())->toBeNull();
});

it('uses the client bound in the container', function (): void {
    app()->bind(HetznerClientContract::class, fn (): HetznerClient => new HetznerClient('other-token', 'https://hetzner.test/v1', 10, 5, 0, 0));
    app()->forgetInstance(Hetzner::class);
    Http::fake(['*' => Http::response(hetznerFixture('location'))]);

    resolve(Hetzner::class)->locations()->find(1);

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://hetzner.test/v1/locations/1');
});
