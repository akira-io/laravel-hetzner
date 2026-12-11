# Errors and rate limits

## Exceptions

Every exception extends `Akira\Hetzner\Exceptions\HetznerException`, which exposes the HTTP `status`, the Hetzner `errorCode` and the error `details`. The message is the one Hetzner sent. The token never appears in a message.

| Exception | When |
|-----------|------|
| `MissingTokenException` | No token was configured or passed to `withToken()`. |
| `UnauthorizedException` | 401, the token is invalid. |
| `ForbiddenException` | 403, the token cannot read this resource. |
| `NotFoundException` | 404, the resource does not exist in this project. |
| `InvalidInputException` | 400 or 422, a filter or parameter was rejected. |
| `RateLimitExceededException` | 429, carries the `rateLimit` from the response. |
| `ServerErrorException` | 5xx, after the retries ran out. |
| `ConnectionFailedException` | Hetzner could not be reached, after the retries ran out. |
| `RequestFailedException` | Any other failed status. |

```php
use Akira\Hetzner\Exceptions\HetznerException;
use Akira\Hetzner\Exceptions\NotFoundException;

try {
    $server = Hetzner::servers()->find($id);
} catch (NotFoundException) {
    $server = null;
} catch (HetznerException $exception) {
    report($exception);
}
```

## Retries

Failed connections and 502, 503 and 504 responses are retried `retry.times` times, waiting `retry.sleep_ms` between attempts. Other errors are thrown at once.

## Rate limit

After each successful request the client keeps the values of Hetzner's rate limit headers:

```php
$rateLimit = Hetzner::rateLimit();

$rateLimit?->limit;
$rateLimit?->remaining;
$rateLimit?->resetsAt;
```

It is `null` until the first request, and when Hetzner sends no rate limit headers.

---

Previous: [Usage](02-usage.md) | Next: [Testing your app](04-testing-your-app.md)
