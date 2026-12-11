<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Enums\ActionStatus;
use Akira\Hetzner\Http\Paginator;
use Akira\Hetzner\Resources\ActionResource;
use Akira\Hetzner\Resources\ServerResource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('finds an action by id', function (): void {
    Http::fake(['*' => Http::response(hetznerFixture('action'))]);

    $action = new ActionResource(resolve(HetznerClientContract::class))->find(13);

    expect($action->command)->toBe('start_resource');
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/actions/13');
});

it('lists the actions of a server with filters', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('actions', [hetznerFixture('action')['action']]))]);
    $resource = new ServerResource(resolve(HetznerClientContract::class), new Paginator());

    $actions = $resource->actions(42, [ActionStatus::Error, ActionStatus::Running], ['started:desc'])->all();

    expect($actions)->toHaveCount(1)
        ->and($actions[0]->id)->toBe(42);
    Http::assertSent(fn (Request $request): bool => $request->data() === [
        'status' => 'error,running',
        'sort' => 'started:desc',
        'page' => 1,
        'per_page' => 50,
    ] && str_starts_with($request->url(), 'https://api.hetzner.cloud/v1/servers/42/actions?'));
});

it('lists the actions of a server without filters', function (): void {
    Http::fake(['*' => Http::response(hetznerPage('actions', []))]);
    $resource = new ServerResource(resolve(HetznerClientContract::class), new Paginator());

    expect($resource->actions(42)->all())->toBe([]);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers/42/actions?page=1&per_page=50');
});
