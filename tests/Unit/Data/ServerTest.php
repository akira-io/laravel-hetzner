<?php

declare(strict_types=1);

use Akira\Hetzner\Data\Server;
use Akira\Hetzner\Enums\ServerStatus;

it('hydrates a server', function (): void {
    $server = Server::fromArray(hetznerFixture('server')['server']);

    expect($server->id)->toBe(42)
        ->and($server->name)->toBe('my-resource')
        ->and($server->status)->toBe(ServerStatus::Running)
        ->and($server->created->toIso8601ZuluString())->toBe('2016-01-30T23:55:00Z')
        ->and($server->publicNet->ipv4?->ip)->toBe('1.2.3.4')
        ->and($server->publicNet->ipv4?->blocked)->toBeFalse()
        ->and($server->publicNet->ipv6?->ip)->toBe('2001:db8::/64')
        ->and($server->serverType->name)->toBe('cpx22')
        ->and($server->location->networkZone)->toBe('eu-central')
        ->and($server->imageName)->toBe('ubuntu-24.04')
        ->and($server->rescueEnabled)->toBeFalse()
        ->and($server->locked)->toBeFalse()
        ->and($server->backupWindow)->toBe('22-02')
        ->and($server->outgoingTraffic)->toBe(123456)
        ->and($server->ingoingTraffic)->toBe(123456)
        ->and($server->includedTraffic)->toBe(654321)
        ->and($server->primaryDiskSize)->toBe(50)
        ->and($server->labels)->toBe(['env' => 'prod']);
});

it('maps an unknown status to unknown', function (): void {
    $payload = hetznerFixture('server')['server'];
    $payload['status'] = 'hibernating';

    expect(Server::fromArray($payload)->status)->toBe(ServerStatus::Unknown);
});

it('accepts a server without image, addresses, backups or traffic', function (): void {
    $payload = hetznerFixture('server')['server'];
    $payload['image'] = null;
    $payload['public_net']['ipv4'] = null;
    $payload['public_net']['ipv6'] = null;
    $payload['backup_window'] = null;
    $payload['outgoing_traffic'] = null;
    $payload['ingoing_traffic'] = null;
    $payload['included_traffic'] = null;

    $server = Server::fromArray($payload);

    expect($server->imageName)->toBeNull()
        ->and($server->publicNet->ipv4)->toBeNull()
        ->and($server->publicNet->ipv6)->toBeNull()
        ->and($server->backupWindow)->toBeNull()
        ->and($server->outgoingTraffic)->toBeNull()
        ->and($server->ingoingTraffic)->toBeNull()
        ->and($server->includedTraffic)->toBeNull();
});

it('falls back to the image description when it has no name', function (): void {
    $payload = hetznerFixture('server')['server'];
    $payload['image']['name'] = null;

    expect(Server::fromArray($payload)->imageName)->toBe('Ubuntu 24.04 Standard 64 bit');
});
