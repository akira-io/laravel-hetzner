<?php

declare(strict_types=1);

namespace Akira\Hetzner;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class HetznerServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-hetzner')
            ->hasConfigFile('hetzner');
    }
}
