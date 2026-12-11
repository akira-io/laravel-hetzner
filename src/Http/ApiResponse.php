<?php

declare(strict_types=1);

namespace Akira\Hetzner\Http;

use Akira\Hetzner\Data\RateLimit;
use Illuminate\Http\Client\Response;

final readonly class ApiResponse
{
    public function __construct(
        public Response $response,
        public ?RateLimit $rateLimit = null,
    ) {}

    public function withRateLimit(RateLimit $rateLimit): self
    {
        return new self($this->response, $rateLimit);
    }

    /**
     * @return array<array-key, mixed>
     */
    public function json(): array
    {
        $decoded = $this->response->json();

        return is_array($decoded) ? $decoded : [];
    }
}
