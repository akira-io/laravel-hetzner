<?php

declare(strict_types=1);

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Exceptions\ConnectionFailedException;
use Akira\Hetzner\Exceptions\MissingTokenException;
use Akira\Hetzner\Exceptions\NotFoundException;
use Akira\Hetzner\Exceptions\RateLimitExceededException;
use Akira\Hetzner\Exceptions\ServerErrorException;
use Akira\Hetzner\Hetzner;
use Akira\Hetzner\Http\HetznerClient;
use Akira\Hetzner\Http\Paginator;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

function hetznerClient(?string $token = 'test-token'): HetznerClient
{
    return new HetznerClient($token, 'https://api.hetzner.cloud/v1', 10, 5, 2, 0);
}

beforeEach(function (): void {
    Sleep::fake();
});

it('sends the bearer token, accept json and the user agent', function (): void {
    Http::fake(['*' => Http::response(['servers' => []])]);

    hetznerClient()->get('/servers');

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token')
        && $request->hasHeader('Accept', 'application/json')
        && str_starts_with($request->header('User-Agent')[0], 'akira-laravel-hetzner/'));
});

it('builds the url from the base url, path and query', function (): void {
    Http::fake(['*' => Http::response(['servers' => []])]);

    $payload = hetznerClient()->get('/servers', ['page' => 2]);

    expect($payload)->toBe(['servers' => []]);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?page=2');
});

it('throws when no token is available', function (?string $token): void {
    Http::fake();

    expect(fn (): array => hetznerClient($token)->get('/servers'))->toThrow(MissingTokenException::class);
    Http::assertNothingSent();
})->with([null, '', '   ']);

it('throws when withToken receives a blank token', function (): void {
    Http::fake();

    expect(fn (): array => hetznerClient()->withToken(' ')->get('/servers'))->toThrow(MissingTokenException::class);
});

it('returns a new client from withToken', function (): void {
    Http::fake(['*' => Http::response([])]);
    $original = hetznerClient();

    $original->withToken('other-token')->get('/servers');
    $original->get('/servers');

    $tokens = Http::recorded()->map(fn (array $pair): string => $pair[0]->header('Authorization')[0])->all();
    expect($tokens)->toBe(['Bearer other-token', 'Bearer test-token']);
});

it('retries 503 and maps the last one to a server error', function (): void {
    Http::fakeSequence()->push([], 503)->push([], 503)->push([], 503);

    expect(fn (): array => hetznerClient()->get('/servers'))->toThrow(ServerErrorException::class);
    Http::assertSentCount(3);
});

it('returns the payload when a retry succeeds', function (): void {
    Http::fakeSequence()->push([], 502)->push(['servers' => []], 200);

    expect(hetznerClient()->get('/servers'))->toBe(['servers' => []]);
    Http::assertSentCount(2);
});

it('does not retry a 404', function (): void {
    Http::fake(['*' => Http::response(['error' => ['code' => 'not_found', 'message' => 'not found']], 404)]);

    expect(fn (): array => hetznerClient()->get('/servers/1'))->toThrow(NotFoundException::class);
    Http::assertSentCount(1);
});

it('drops the connection failure chain that carries the request headers', function (): void {
    $attempts = 0;
    Http::fake(function () use (&$attempts): never {
        $attempts++;

        throw new ConnectionException('cURL error 28: timed out', 0, new ConnectException('cURL error 28: timed out', new GuzzleRequest('GET', 'https://api.hetzner.cloud/v1/servers', ['Authorization' => 'Bearer test-token'])));
    });

    expect(fn (): array => hetznerClient()->get('/servers'))->toThrow(
        function (ConnectionFailedException $thrown): void {
            expect($thrown->getPrevious())->toBeNull()
                ->and($thrown->getMessage())->not->toContain('test-token');
        },
    );
    expect($attempts)->toBe(3);
});

it('exposes the rate limit of the last response', function (): void {
    Http::fake(['*' => Http::response([], 200, [
        'RateLimit-Limit' => '3600',
        'RateLimit-Remaining' => '42',
        'RateLimit-Reset' => '1735689600',
    ])]);
    $client = hetznerClient();

    expect($client->rateLimit())->toBeNull();

    $client->get('/servers');

    expect($client->rateLimit()?->remaining)->toBe(42);
});

it('resolves the contract from the container with the config token', function (): void {
    Http::fake(['*' => Http::response([])]);

    resolve(HetznerClientContract::class)->get('/locations');

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token')
        && $request->url() === 'https://api.hetzner.cloud/v1/locations');
});

it('repeats the query key for list values', function (): void {
    Http::fake(['*' => Http::response([])]);

    hetznerClient()->get('/servers', ['status' => ['running', 'off'], 'name' => 'web 1', 'page' => 2]);

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.hetzner.cloud/v1/servers?status=running&status=off&name=web%201&page=2');
});

it('keeps the rate limit on a 429 that went through the client', function (): void {
    Http::fake(['*' => Http::response(['error' => ['code' => 'rate_limit_exceeded', 'message' => 'limit reached']], 429, [
        'RateLimit-Limit' => '3600',
        'RateLimit-Remaining' => '0',
        'RateLimit-Reset' => '1735689600',
    ])]);

    expect(fn (): array => hetznerClient()->get('/servers'))->toThrow(
        function (RateLimitExceededException $thrown): void {
            expect($thrown->rateLimit?->remaining)->toBe(0);
        },
    );
});

it('hides the token from dumps', function (): void {
    $client = hetznerClient('secret-token');

    expect(print_r($client, true))->not->toContain('secret-token')
        ->and(print_r(new Hetzner($client, new Paginator()), true))->not->toContain('secret-token');
});

it('refuses to be serialized', function (): void {
    expect(fn (): string => serialize(hetznerClient('secret-token')))->toThrow(LogicException::class);
});
