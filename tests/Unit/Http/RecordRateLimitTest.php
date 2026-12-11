<?php

declare(strict_types=1);

use Akira\Hetzner\Http\ApiResponse;
use Akira\Hetzner\Http\Pipes\RecordRateLimit;
use Illuminate\Support\Facades\Http;

function passThroughRateLimit(ApiResponse $response): ApiResponse
{
    return new RecordRateLimit()->handle($response, fn (ApiResponse $passed): ApiResponse => $passed);
}

it('reads the rate limit headers', function (): void {
    Http::fake(['*' => Http::response([], 200, [
        'RateLimit-Limit' => '3600',
        'RateLimit-Remaining' => '3599',
        'RateLimit-Reset' => '1735689600',
    ])]);

    $rateLimit = passThroughRateLimit(new ApiResponse(Http::get('https://api.hetzner.cloud/v1/servers')))->rateLimit;

    expect($rateLimit?->limit)->toBe(3600)
        ->and($rateLimit?->remaining)->toBe(3599)
        ->and($rateLimit?->resetsAt->getTimestamp())->toBe(1735689600);
});

it('leaves the rate limit empty without headers', function (): void {
    Http::fake(['*' => Http::response([], 200)]);

    expect(passThroughRateLimit(new ApiResponse(Http::get('https://api.hetzner.cloud/v1/servers')))->rateLimit)->toBeNull();
});

it('ignores non numeric rate limit headers', function (): void {
    Http::fake(['*' => Http::response([], 200, [
        'RateLimit-Limit' => 'lots',
        'RateLimit-Remaining' => '1',
        'RateLimit-Reset' => '1735689600',
    ])]);

    expect(passThroughRateLimit(new ApiResponse(Http::get('https://api.hetzner.cloud/v1/servers')))->rateLimit)->toBeNull();
});
