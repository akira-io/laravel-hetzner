<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Akira\Hetzner\Enums\ServerStatus;
use Carbon\CarbonImmutable;
use Illuminate\Support\Fluent;

final readonly class Server
{
    /**
     * @param  array<string, string>  $labels
     */
    public function __construct(
        public int $id,
        public string $name,
        public ServerStatus $status,
        public CarbonImmutable $created,
        public PublicNet $publicNet,
        public ServerType $serverType,
        public Location $location,
        public ?string $imageName,
        public bool $rescueEnabled,
        public bool $locked,
        public ?string $backupWindow,
        public ?int $outgoingTraffic,
        public ?int $ingoingTraffic,
        public ?int $includedTraffic,
        public int $primaryDiskSize,
        public array $labels,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $server = new Fluent($data);

        return new self(
            $server->integer('id'),
            $server->string('name')->toString(),
            ServerStatus::fromApi($server->string('status')->toString()),
            CarbonImmutable::parse($server->string('created')->toString()),
            PublicNet::fromArray($server->array('public_net')),
            ServerType::fromArray($server->array('server_type')),
            Location::fromArray($server->array('location')),
            self::imageName($server),
            $server->boolean('rescue_enabled'),
            $server->boolean('locked'),
            $server->filled('backup_window') ? $server->string('backup_window')->toString() : null,
            $server->filled('outgoing_traffic') ? $server->integer('outgoing_traffic') : null,
            $server->filled('ingoing_traffic') ? $server->integer('ingoing_traffic') : null,
            $server->filled('included_traffic') ? $server->integer('included_traffic') : null,
            $server->integer('primary_disk_size'),
            $server->collect('labels')
                ->mapWithKeys(fn (mixed $value, int|string $key): array => [(string) $key => is_scalar($value) ? (string) $value : ''])
                ->all(),
        );
    }

    /**
     * @param  Fluent<array-key, mixed>  $server
     */
    private static function imageName(Fluent $server): ?string
    {
        if ($server->filled('image.name')) {
            return $server->string('image.name')->toString();
        }

        return $server->filled('image.description') ? $server->string('image.description')->toString() : null;
    }
}
