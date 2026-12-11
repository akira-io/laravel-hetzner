<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class ServerTypePrice
{
    public function __construct(
        public string $location,
        public string $hourlyNet,
        public string $hourlyGross,
        public string $monthlyNet,
        public string $monthlyGross,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $price = new Fluent($data);

        return new self(
            $price->string('location')->toString(),
            $price->string('price_hourly.net')->toString(),
            $price->string('price_hourly.gross')->toString(),
            $price->string('price_monthly.net')->toString(),
            $price->string('price_monthly.gross')->toString(),
        );
    }
}
