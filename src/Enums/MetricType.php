<?php

declare(strict_types=1);

namespace Akira\Hetzner\Enums;

enum MetricType: string
{
    case Cpu = 'cpu';
    case Disk = 'disk';
    case Network = 'network';
}
