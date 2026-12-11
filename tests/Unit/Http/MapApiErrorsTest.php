<?php

declare(strict_types=1);

use Akira\Hetzner\Data\RateLimit;
use Akira\Hetzner\Exceptions\ForbiddenException;
use Akira\Hetzner\Exceptions\HetznerException;
use Akira\Hetzner\Exceptions\InvalidInputException;
use Akira\Hetzner\Exceptions\NotFoundException;
use Akira\Hetzner\Exceptions\RateLimitExceededException;
use Akira\Hetzner\Exceptions\RequestFailedException;
use Akira\Hetzner\Exceptions\ServerErrorException;
use Akira\Hetzner\Exceptions\UnauthorizedException;
use Akira\Hetzner\Http\ApiResponse;
use Akira\Hetzner\Http\Pipes\MapApiErrors;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;

function mapApiErrors(ApiResponse $response): ApiResponse
{
    return new MapApiErrors()->handle($response, fn (ApiResponse $passed): ApiResponse => $passed);
}

function apiErrorResponse(int $status, mixed $body): ApiResponse
{
    Http::fake(['*' => Http::response($body, $status)]);

    return new ApiResponse(Http::get('https://api.hetzner.cloud/v1/servers/1'));
}

it('maps the hetzner error to its exception', function (int $status, string $code, string $exception): void {
    $response = apiErrorResponse($status, ['error' => [
        'code' => $code,
        'message' => "failed with {$code}",
        'details' => ['fields' => [['name' => 'name']]],
    ]]);

    expect(fn (): ApiResponse => mapApiErrors($response))->toThrow(
        function (HetznerException $thrown) use ($exception, $status, $code): void {
            expect($thrown)->toBeInstanceOf($exception)
                ->and($thrown->status)->toBe($status)
                ->and($thrown->errorCode)->toBe($code)
                ->and($thrown->getMessage())->toBe("failed with {$code}")
                ->and($thrown->details)->toBe(['fields' => [['name' => 'name']]]);
        },
    );
})->with([
    [401, 'unauthorized', UnauthorizedException::class],
    [403, 'forbidden', ForbiddenException::class],
    [404, 'not_found', NotFoundException::class],
    [400, 'json_error', InvalidInputException::class],
    [422, 'invalid_input', InvalidInputException::class],
    [429, 'rate_limit_exceeded', RateLimitExceededException::class],
    [500, 'server_error', ServerErrorException::class],
    [503, 'unavailable', ServerErrorException::class],
    [409, 'conflict', RequestFailedException::class],
]);

it('maps a non json 502 body to a server error', function (): void {
    $response = apiErrorResponse(502, '<html>Bad Gateway</html>');

    expect(fn (): ApiResponse => mapApiErrors($response))->toThrow(
        function (ServerErrorException $thrown): void {
            expect($thrown->errorCode)->toBeNull()
                ->and($thrown->status)->toBe(502)
                ->and($thrown->details)->toBe([])
                ->and($thrown->getMessage())->toBe('Hetzner API request failed with status 502.');
        },
    );
});

it('attaches the rate limit to a 429', function (): void {
    $rateLimit = new RateLimit(3600, 0, CarbonImmutable::createFromTimestamp(1735689600));
    $response = apiErrorResponse(429, ['error' => ['code' => 'rate_limit_exceeded', 'message' => 'slow down']])
        ->withRateLimit($rateLimit);

    expect(fn (): ApiResponse => mapApiErrors($response))->toThrow(
        function (RateLimitExceededException $thrown) use ($rateLimit): void {
            expect($thrown->rateLimit)->toBe($rateLimit);
        },
    );
});

it('passes a successful response through untouched', function (): void {
    $response = apiErrorResponse(200, ['server' => ['id' => 1]]);

    expect(mapApiErrors($response))->toBe($response)
        ->and($response->json())->toBe(['server' => ['id' => 1]]);
});
