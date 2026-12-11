<?php

declare(strict_types=1);

use Akira\Hetzner\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function hetznerFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}

function hetznerPage(string $key, array $items, ?int $nextPage = null): array
{
    return [$key => $items, 'meta' => ['pagination' => ['page' => 1, 'per_page' => 50, 'next_page' => $nextPage]]];
}
