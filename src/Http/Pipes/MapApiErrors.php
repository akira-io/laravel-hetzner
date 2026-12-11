<?php

declare(strict_types=1);

namespace Akira\Hetzner\Http\Pipes;

use Akira\Hetzner\Exceptions\ForbiddenException;
use Akira\Hetzner\Exceptions\HetznerException;
use Akira\Hetzner\Exceptions\InvalidInputException;
use Akira\Hetzner\Exceptions\NotFoundException;
use Akira\Hetzner\Exceptions\RateLimitExceededException;
use Akira\Hetzner\Exceptions\RequestFailedException;
use Akira\Hetzner\Exceptions\ServerErrorException;
use Akira\Hetzner\Exceptions\UnauthorizedException;
use Akira\Hetzner\Http\ApiResponse;
use Closure;
use Illuminate\Support\Arr;

final class MapApiErrors
{
    /**
     * @param  Closure(ApiResponse): ApiResponse  $next
     */
    public function handle(ApiResponse $response, Closure $next): ApiResponse
    {
        throw_unless($response->response->successful(), $this->exceptionFor($response));

        return $next($response);
    }

    private function exceptionFor(ApiResponse $response): HetznerException
    {
        $status = $response->response->status();
        $error = Arr::wrap(Arr::get($response->json(), 'error'));
        $code = is_string($error['code'] ?? null) ? $error['code'] : null;
        $details = Arr::wrap($error['details'] ?? []);
        $message = is_string($error['message'] ?? null)
            ? $error['message']
            : "Hetzner API request failed with status {$status}.";

        return match (true) {
            $status === 401 => new UnauthorizedException($message, $status, $code, $details),
            $status === 403 => new ForbiddenException($message, $status, $code, $details),
            $status === 404 => new NotFoundException($message, $status, $code, $details),
            in_array($status, [400, 422], true) => new InvalidInputException($message, $status, $code, $details),
            $status === 429 => new RateLimitExceededException($message, $status, $code, $details, $response->rateLimit),
            $status >= 500 => new ServerErrorException($message, $status, $code, $details),
            default => new RequestFailedException($message, $status, $code, $details),
        };
    }
}
