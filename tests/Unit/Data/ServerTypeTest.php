<?php

declare(strict_types=1);

use Akira\Hetzner\Data\ServerType;

it('hydrates a server type with prices and available locations', function (): void {
    $serverType = ServerType::fromArray(hetznerFixture('server_type')['server_type']);
    $price = $serverType->prices->first();

    expect($serverType->id)->toBe(1)
        ->and($serverType->name)->toBe('cpx22')
        ->and($serverType->description)->toBe('CPX22')
        ->and($serverType->cores)->toBe(2)
        ->and($serverType->memory)->toBe(4.0)
        ->and($serverType->disk)->toBe(80)
        ->and($serverType->storageType)->toBe('local')
        ->and($serverType->cpuType)->toBe('shared')
        ->and($serverType->architecture)->toBe('x86')
        ->and($serverType->category)->toBe('Shared vCPU')
        ->and($serverType->locations->all())->toBe(['fsn1'])
        ->and($price?->location)->toBe('fsn1')
        ->and($price?->hourlyNet)->toBe('1.0000')
        ->and($price?->hourlyGross)->toBe('1.1900')
        ->and($price?->monthlyNet)->toBe('1.0000')
        ->and($price?->monthlyGross)->toBe('1.1900');
});

it('leaves out locations where the type is unavailable', function (): void {
    $payload = hetznerFixture('server_type')['server_type'];
    $payload['locations'][] = ['id' => 2, 'name' => 'nbg1', 'available' => false];
    $payload['category'] = null;

    $serverType = ServerType::fromArray($payload);

    expect($serverType->locations->all())->toBe(['fsn1'])
        ->and($serverType->category)->toBeNull();
});
