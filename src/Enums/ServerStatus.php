<?php

declare(strict_types=1);

namespace Akira\Hetzner\Enums;

enum ServerStatus: string
{
    case Running = 'running';
    case Initializing = 'initializing';
    case Starting = 'starting';
    case Stopping = 'stopping';
    case Off = 'off';
    case Deleting = 'deleting';
    case Migrating = 'migrating';
    case Rebuilding = 'rebuilding';
    case Unknown = 'unknown';

    public static function fromApi(string $value): self
    {
        return self::tryFrom($value) ?? self::Unknown;
    }
}
