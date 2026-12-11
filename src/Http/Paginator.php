<?php

declare(strict_types=1);

namespace Akira\Hetzner\Http;

use Akira\Hetzner\Contracts\HetznerClientContract;
use Closure;
use Generator;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;

final class Paginator
{
    private const int PER_PAGE = 50;

    /**
     * @template TItem
     *
     * @param  array<string, scalar|list<scalar>>  $query
     * @param  Closure(array<array-key, mixed>): TItem  $map
     * @return LazyCollection<int, TItem>
     */
    public function lazy(HetznerClientContract $client, string $path, string $key, array $query, Closure $map): LazyCollection
    {
        return LazyCollection::make(function () use ($client, $path, $key, $query, $map): Generator {
            $page = 1;

            while ($page !== null) {
                $payload = $client->get($path, [...$query, 'page' => $page, 'per_page' => self::PER_PAGE]);

                foreach (Arr::wrap(Arr::get($payload, $key, [])) as $item) {
                    yield $map(Arr::wrap($item));
                }

                $nextPage = Arr::get($payload, 'meta.pagination.next_page');
                $page = is_int($nextPage) && $nextPage > $page ? $nextPage : null;
            }
        })->values();
    }
}
