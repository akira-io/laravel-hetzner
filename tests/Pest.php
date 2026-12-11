<?php

declare(strict_types=1);

use Akira\Hetzner\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function hetznerFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}
