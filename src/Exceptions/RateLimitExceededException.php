<?php

declare(strict_types=1);

namespace Akira\Hetzner\Exceptions;

use Akira\Hetzner\Data\RateLimit;

final class RateLimitExceededException extends HetznerException
{
    /**
     * @param  array<array-key, mixed>  $details
     */
    public function __construct(
        string $message,
        int $status,
        ?string $errorCode,
        array $details,
        public readonly ?RateLimit $rateLimit,
    ) {
        parent::__construct($message, $status, $errorCode, $details);
    }
}
