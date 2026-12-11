<?php

declare(strict_types=1);

namespace Akira\Hetzner\Tests;

use Akira\Hetzner\HetznerServiceProvider;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase as Orchestra;
use Override;

abstract class TestCase extends Orchestra
{
    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
    }

    #[Override]
    protected function getPackageProviders($app): array
    {
        return [HetznerServiceProvider::class];
    }

    #[Override]
    protected function defineEnvironment($app): void
    {
        config()->set('hetzner.token', 'test-token');
    }
}
