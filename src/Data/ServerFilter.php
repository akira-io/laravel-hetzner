<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Akira\Hetzner\Enums\ServerStatus;

final readonly class ServerFilter
{
    /**
     * @param  array<int, ServerStatus>  $status
     * @param  array<int, string>  $sort
     */
    public function __construct(
        public ?string $name = null,
        public ?string $labelSelector = null,
        public array $status = [],
        public array $sort = [],
    ) {}

    /**
     * @return array<string, string|list<string>>
     */
    public function toQuery(): array
    {
        return array_filter([
            'name' => $this->name,
            'label_selector' => $this->labelSelector,
            'status' => array_values(array_map(fn (ServerStatus $status): string => $status->value, $this->status)),
            'sort' => array_values($this->sort),
        ], filled(...));
    }
}
