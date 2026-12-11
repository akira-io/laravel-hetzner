<?php

declare(strict_types=1);

use Akira\Hetzner\Data\Action;
use Akira\Hetzner\Enums\ActionStatus;

it('hydrates a finished action with an error', function (): void {
    $action = Action::fromArray(hetznerFixture('action')['action']);

    expect($action->id)->toBe(42)
        ->and($action->command)->toBe('start_resource')
        ->and($action->status)->toBe(ActionStatus::Success)
        ->and($action->progress)->toBe(100)
        ->and($action->started->toIso8601ZuluString())->toBe('2016-01-30T23:55:00Z')
        ->and($action->finished?->toIso8601ZuluString())->toBe('2016-01-30T23:55:00Z')
        ->and($action->resources->first()?->id)->toBe(42)
        ->and($action->resources->first()?->type)->toBe('server')
        ->and($action->error?->code)->toBe('action_failed')
        ->and($action->error?->message)->toBe('Action failed');
});

it('hydrates a running action without finish time or error', function (): void {
    $payload = hetznerFixture('action')['action'];
    $payload['status'] = 'running';
    $payload['finished'] = null;
    $payload['error'] = null;

    $action = Action::fromArray($payload);

    expect($action->status)->toBe(ActionStatus::Running)
        ->and($action->finished)->toBeNull()
        ->and($action->error)->toBeNull();
});

it('treats an unknown action status as still running', function (): void {
    $payload = hetznerFixture('action')['action'];
    $payload['status'] = 'paused';

    expect(Action::fromArray($payload)->status)->toBe(ActionStatus::Running);
});
