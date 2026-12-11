<?php

declare(strict_types=1);

it('merges the default config', function (): void {
    expect(config('hetzner.base_url'))->toBe('https://api.hetzner.cloud/v1')
        ->and(config('hetzner.timeout'))->toBe(10)
        ->and(config('hetzner.connect_timeout'))->toBe(5)
        ->and(config('hetzner.retry.times'))->toBe(2)
        ->and(config('hetzner.retry.sleep_ms'))->toBe(200);
});
