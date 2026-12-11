# Testing your app

The package talks to Hetzner through the Laravel HTTP client, so `Http::fake()` covers it. No request leaves your test suite.

```php
use Akira\Hetzner\Facades\Hetzner;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('lists the servers of a company', function (): void {
    Http::fake([
        'api.hetzner.cloud/v1/servers*' => Http::response([
            'servers' => [$serverPayload],
            'meta' => ['pagination' => ['page' => 1, 'per_page' => 50, 'next_page' => null]],
        ]),
    ]);

    $servers = Hetzner::withToken('test-token')->servers()->all();

    expect($servers)->toHaveCount(1);
    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token'));
});
```

List responses need `meta.pagination.next_page`; set it to `null` to end the list. Use the response examples from the Hetzner Cloud API reference as payloads.

To exercise an error path, fake the status and the error body:

```php
Http::fake([
    'api.hetzner.cloud/*' => Http::response(['error' => ['code' => 'not_found', 'message' => 'server not found']], 404),
]);
```

Call `Http::preventStrayRequests()` in your base test case so a missing fake fails the test instead of reaching Hetzner.

---

Previous: [Errors and rate limits](03-errors-and-rate-limits.md) | Next: [Index](00-index.md)
