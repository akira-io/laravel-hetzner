# Usage

Use the `Hetzner` facade, or inject `Akira\Hetzner\Hetzner` where you prefer constructor injection.

## Servers

```php
use Akira\Hetzner\Data\ServerFilter;
use Akira\Hetzner\Enums\ServerStatus;
use Akira\Hetzner\Facades\Hetzner;

$servers = Hetzner::servers()->all();

$production = Hetzner::servers()->all(new ServerFilter(
    labelSelector: 'env=prod',
    status: [ServerStatus::Running, ServerStatus::Off],
    sort: ['name:asc'],
));

$server = Hetzner::servers()->find(42);
```

`all()` returns a `LazyCollection` of `Server` objects. Pages of 50 are requested only as you iterate, so `->first()` costs one request and `->all()` reads every page.

A `Server` carries its `id`, `name`, `status`, `created`, `publicNet` (with `ipv4` and `ipv6`), `serverType`, `location`, `imageName`, `rescueEnabled`, `locked`, `backupWindow`, traffic counters, `primaryDiskSize` and `labels`. A status the package does not know yet becomes `ServerStatus::Unknown`.

## Metrics

```php
use Akira\Hetzner\Enums\MetricType;

$metrics = Hetzner::servers()->metrics(
    42,
    [MetricType::Cpu, MetricType::Network],
    now()->subHours(6),
    now(),
    step: 300,
);

$metrics->cpu()?->points;
$metrics->series('network.0.bandwidth.in')?->points;
```

Start and end are sent to Hetzner in UTC whatever their timezone. Each series holds `MetricPoint` objects with `at` and `value`. Samples Hetzner reports as `NaN` are left out. An empty list of types throws an `InvalidArgumentException` before any request is sent.

## Actions

```php
use Akira\Hetzner\Enums\ActionStatus;

$action = Hetzner::actions()->find(13);

$failed = Hetzner::servers()->actions(42, status: [ActionStatus::Error], sort: ['started:desc']);
```

## Server types and locations

```php
$serverTypes = Hetzner::serverTypes()->all();
$location = Hetzner::locations()->find(1);
```

A `ServerType` lists its prices per location as decimal strings, exactly as Hetzner returns them, and the names of the locations where it can be ordered.

## A token per call

```php
$client = Hetzner::withToken($company->hetzner_token);

$client->servers()->all();
$client->rateLimit();
```

`withToken()` returns a new instance. The shared instance keeps the configured token, and each instance keeps the rate limit of its own token.

---

Previous: [Installation](01-installation.md) | Next: [Errors and rate limits](03-errors-and-rate-limits.md)
