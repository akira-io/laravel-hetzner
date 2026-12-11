<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class ActionError
{
    public function __construct(
        public string $code,
        public string $message,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $error = new Fluent($data);

        return new self($error->string('code')->toString(), $error->string('message')->toString());
    }
}
