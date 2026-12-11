<p align="center">
  <img src="assets/banner.svg" alt="Laravel Hetzner" />
</p>

<p align="center">
  <a href="https://packagist.org/packages/akira/laravel-hetzner"><img src="https://img.shields.io/packagist/v/akira/laravel-hetzner.svg" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/akira/laravel-hetzner"><img src="https://img.shields.io/packagist/dt/akira/laravel-hetzner.svg" alt="downloads"></a>
  <a href="https://github.com/akira-io/laravel-hetzner/actions/workflows/run-tests.yml"><img src="https://github.com/akira-io/laravel-hetzner/actions/workflows/run-tests.yml/badge.svg" alt="tests"></a>
  <img src="https://img.shields.io/packagist/l/akira/laravel-hetzner.svg" alt="license">
  <img src="https://img.shields.io/packagist/php-v/akira/laravel-hetzner" alt="php">
</p>

A strictly typed Laravel client for the Hetzner Cloud API, built on the Laravel HTTP client. It reads
servers, server metrics, actions, server types and locations, returns readonly data objects, pages
through list endpoints lazily, and accepts a different API token per call.

## Install

Requires PHP 8.5 and Laravel 13.

```bash
composer require akira/laravel-hetzner
```

Set the token of the Hetzner project you read by default:

```dotenv
HETZNER_TOKEN=your-read-only-token
```

## Quick start

```php
use Akira\Hetzner\Data\ServerFilter;
use Akira\Hetzner\Enums\MetricType;
use Akira\Hetzner\Enums\ServerStatus;
use Akira\Hetzner\Facades\Hetzner;

$running = Hetzner::servers()->all(new ServerFilter(status: [ServerStatus::Running]));

foreach ($running as $server) {
    echo $server->name, ' ', $server->publicNet->ipv4?->ip, PHP_EOL;
}

$cpu = Hetzner::withToken($link->hetzner_token)
    ->servers()
    ->metrics(42, [MetricType::Cpu], now()->subDay(), now())
    ->cpu();
```

## Documentation

- [Index](docs/00-index.md)
- [Installation](docs/01-installation.md)
- [Usage](docs/02-usage.md)
- [Errors and rate limits](docs/03-errors-and-rate-limits.md)
- [Testing your app](docs/04-testing-your-app.md)
- Hetzner Cloud API reference: https://docs.hetzner.cloud

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG.md](CHANGELOG.md) for what has changed recently.

## Contributing

Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Kidiatoliny](https://github.com/kidiatoliny)
- [All Contributors](https://github.com/akira-io/laravel-hetzner/graphs/contributors)

## License

The MIT License (MIT). Please see [LICENSE-MIT](LICENSE-MIT) for more information.
