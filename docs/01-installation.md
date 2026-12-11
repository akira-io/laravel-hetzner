# Installation

## Requirements

- PHP 8.5
- Laravel 13

## Composer

```bash
composer require akira/laravel-hetzner
```

Before the package is published, an application can load it from a local checkout with a `path` repository:

```json
{
    "repositories": [
        { "type": "path", "url": "../laravel-hetzner" }
    ],
    "require": {
        "akira/laravel-hetzner": "@dev"
    }
}
```

The service provider and the `Hetzner` facade alias are registered through package discovery.

## Configuration

Publish the config file only if you need to change a default:

```bash
php artisan vendor:publish --tag=hetzner-config
```

| Key | Environment variable | Default |
|-----|----------------------|---------|
| `token` | `HETZNER_TOKEN` | none |
| `base_url` | `HETZNER_BASE_URL` | `https://api.hetzner.cloud/v1` |
| `timeout` | `HETZNER_TIMEOUT` | `10` seconds |
| `connect_timeout` | `HETZNER_CONNECT_TIMEOUT` | `5` seconds |
| `retry.times` | `HETZNER_RETRY_TIMES` | `2` retries after the first attempt |
| `retry.sleep_ms` | `HETZNER_RETRY_SLEEP_MS` | `200` milliseconds |

The token is optional when every call passes its own token through `withToken()`. A read-only token is enough: the package never writes to the API.

---

Previous: [Index](00-index.md) | Next: [Usage](02-usage.md)
