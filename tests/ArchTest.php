<?php

declare(strict_types=1);

arch('it will not use debugging functions')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->each->not->toBeUsed();

arch('it uses strict types everywhere')
    ->expect('Akira\Hetzner')
    ->toUseStrictTypes();

arch('it never talks to guzzle directly')
    ->expect('Akira\Hetzner')
    ->not->toUse('GuzzleHttp');

arch()->preset()->security();
