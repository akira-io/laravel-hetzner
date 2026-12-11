<?php

declare(strict_types=1);

namespace Akira\Hetzner\Http;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Data\RateLimit;
use Akira\Hetzner\Exceptions\ConnectionFailedException;
use Akira\Hetzner\Exceptions\MissingTokenException;
use Akira\Hetzner\Http\Pipes\MapApiErrors;
use Akira\Hetzner\Http\Pipes\RecordRateLimit;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use LogicException;
use SensitiveParameter;
use Throwable;
use UnexpectedValueException;

final class HetznerClient implements HetznerClientContract
{
    public const string VERSION = '0.1.0';

    private const array TRANSIENT_STATUSES = [502, 503, 504];

    private ?RateLimit $rateLimit = null;

    public function __construct(
        #[SensitiveParameter]
        private readonly ?string $token,
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly int $connectTimeout,
        private readonly int $retryTimes,
        private readonly int $retrySleepMs,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl, 'token' => '[hidden]', 'rateLimit' => $this->rateLimit];
    }

    /**
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        throw new LogicException('A Hetzner client holds an API token and cannot be serialized.');
    }

    public function get(string $path, array $query = []): array
    {
        try {
            $response = $this->request()->get($path, $this->queryString($query));
        } catch (ConnectionException) {
            throw new ConnectionFailedException('Could not reach the Hetzner API.');
        }

        $apiResponse = resolve(Pipeline::class)
            ->send(new ApiResponse($response))
            ->through([RecordRateLimit::class, MapApiErrors::class])
            ->thenReturn();

        throw_unless($apiResponse instanceof ApiResponse, UnexpectedValueException::class, 'The response pipeline must return an ApiResponse.');

        $this->rateLimit = $apiResponse->rateLimit;

        return $apiResponse->json();
    }

    public function withToken(#[SensitiveParameter] string $token): static
    {
        return new self($token, $this->baseUrl, $this->timeout, $this->connectTimeout, $this->retryTimes, $this->retrySleepMs);
    }

    public function rateLimit(): ?RateLimit
    {
        return $this->rateLimit;
    }

    /**
     * @param  array<string, scalar|list<scalar>>  $query
     */
    private function queryString(array $query): ?string
    {
        $pairs = collect($query)->flatMap(
            fn (mixed $value, string $key): array => array_map(
                fn (string|int|float|bool $item): string => rawurlencode($key).'='.rawurlencode((string) $item),
                Arr::wrap($value),
            ),
        );

        return $pairs->isEmpty() ? null : $pairs->implode('&');
    }

    private function request(): PendingRequest
    {
        $token = mb_trim((string) $this->token);

        throw_if($token === '', MissingTokenException::class, 'No Hetzner API token was configured.');

        return Http::baseUrl($this->baseUrl)
            ->withToken($token)
            ->acceptJson()
            ->withUserAgent('akira-laravel-hetzner/'.self::VERSION)
            ->timeout($this->timeout)
            ->connectTimeout($this->connectTimeout)
            ->retry(
                $this->retryTimes + 1,
                $this->retrySleepMs,
                fn (Throwable $exception): bool => $this->shouldRetry($exception),
                throw: false,
            );
    }

    private function shouldRetry(Throwable $exception): bool
    {
        return $exception instanceof ConnectionException
            || ($exception instanceof RequestException && in_array($exception->response->status(), self::TRANSIENT_STATUSES, true));
    }
}
