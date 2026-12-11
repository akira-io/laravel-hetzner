<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Response;

final readonly class RateLimit
{
    public function __construct(
        public int $limit,
        public int $remaining,
        public CarbonImmutable $resetsAt,
    ) {}

    public static function fromResponse(Response $response): ?self
    {
        $headers = [
            $response->header('RateLimit-Limit'),
            $response->header('RateLimit-Remaining'),
            $response->header('RateLimit-Reset'),
        ];

        if (array_filter($headers, ctype_digit(...)) !== $headers) {
            return null;
        }

        [$limit, $remaining, $reset] = array_map(intval(...), $headers);

        return new self($limit, $remaining, CarbonImmutable::createFromTimestamp($reset));
    }
}
