<?php

declare(strict_types=1);

namespace Akira\Hetzner;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Akira\Hetzner\Http\HetznerClient;
use Illuminate\Contracts\Config\Repository;
use Override;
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

    #[Override]
    public function packageRegistered(): void
    {
        $this->app->bind(function (): HetznerClientContract {
            $config = $this->app->make(Repository::class);
            $token = $config->get('hetzner.token');

            return new HetznerClient(
                is_string($token) ? $token : null,
                $config->string('hetzner.base_url'),
                $config->integer('hetzner.timeout'),
                $config->integer('hetzner.connect_timeout'),
                $config->integer('hetzner.retry.times'),
                $config->integer('hetzner.retry.sleep_ms'),
            );
        });

        $this->app->singleton(Hetzner::class);
    }
}
