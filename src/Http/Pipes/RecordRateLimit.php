<?php

declare(strict_types=1);

namespace Akira\Hetzner\Http\Pipes;

use Akira\Hetzner\Data\RateLimit;
use Akira\Hetzner\Http\ApiResponse;
use Closure;

final class RecordRateLimit
{
    /**
     * @param  Closure(ApiResponse): ApiResponse  $next
     */
    public function handle(ApiResponse $response, Closure $next): ApiResponse
    {
        $rateLimit = RateLimit::fromResponse($response->response);

        return $next($rateLimit instanceof RateLimit ? $response->withRateLimit($rateLimit) : $response);
    }
}
