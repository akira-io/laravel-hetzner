<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class IpAddress
{
    public function __construct(
        public string $ip,
        public bool $blocked,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $address = new Fluent($data);

        return new self($address->string('ip')->toString(), $address->boolean('blocked'));
    }
}
