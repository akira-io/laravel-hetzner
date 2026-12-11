<?php

declare(strict_types=1);

namespace Akira\Hetzner\Exceptions;

use RuntimeException;
use Throwable;

abstract class HetznerException extends RuntimeException
{
    /**
     * @param  array<array-key, mixed>  $details
     */
    public function __construct(
        string $message,
        public readonly int $status = 0,
        public readonly ?string $errorCode = null,
        public readonly array $details = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $status, $previous);
    }
}
