<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class PublicNet
{
    public function __construct(
        public ?IpAddress $ipv4,
        public ?IpAddress $ipv6,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $network = new Fluent($data);

        return new self(
            $network->filled('ipv4') ? IpAddress::fromArray($network->array('ipv4')) : null,
            $network->filled('ipv6') ? IpAddress::fromArray($network->array('ipv6')) : null,
        );
    }
}
