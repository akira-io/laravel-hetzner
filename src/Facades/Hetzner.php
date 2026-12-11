<?php

declare(strict_types=1);

namespace Akira\Hetzner\Facades;

use Akira\Hetzner\Data\RateLimit;
use Akira\Hetzner\Hetzner as HetznerManager;
use Akira\Hetzner\Resources\ActionResource;
use Akira\Hetzner\Resources\LocationResource;
use Akira\Hetzner\Resources\ServerResource;
use Akira\Hetzner\Resources\ServerTypeResource;
use Illuminate\Support\Facades\Facade;
use Override;

/**
 * @method static HetznerManager withToken(string $token)
 * @method static ServerResource servers()
 * @method static ServerTypeResource serverTypes()
 * @method static LocationResource locations()
 * @method static ActionResource actions()
 * @method static RateLimit|null rateLimit()
 */
final class Hetzner extends Facade
{
    #[Override]
    protected static function getFacadeAccessor(): string
    {
        return HetznerManager::class;
    }
}
