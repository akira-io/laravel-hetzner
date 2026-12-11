<?php

declare(strict_types=1);

namespace Akira\Hetzner\Enums;

enum ActionStatus: string
{
    case Running = 'running';
    case Success = 'success';
    case Error = 'error';
}
