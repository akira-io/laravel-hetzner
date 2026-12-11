<?php

declare(strict_types=1);

use Akira\Hetzner\Data\Location;

it('hydrates a location', function (): void {
    $location = Location::fromArray(hetznerFixture('location')['location']);

    expect($location->id)->toBe(42)
        ->and($location->name)->toBe('fsn1')
        ->and($location->description)->toBe('Falkenstein DC Park 1')
        ->and($location->country)->toBe('DE')
        ->and($location->city)->toBe('Falkenstein')
        ->and($location->latitude)->toBe(50.47612)
        ->and($location->longitude)->toBe(12.370071)
        ->and($location->networkZone)->toBe('eu-central');
});
