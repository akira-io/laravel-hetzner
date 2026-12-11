<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Illuminate\Support\Fluent;

final readonly class ActionSubject
{
    public function __construct(
        public int $id,
        public string $type,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $subject = new Fluent($data);

        return new self($subject->integer('id'), $subject->string('type')->toString());
    }
}
