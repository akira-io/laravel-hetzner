# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.1](https://github.com/akira-io/laravel-hetzner/releases/tag/v0.1.1) (2026-12-11)

### Bug Fixes

- **http:** Send list filters as repeated query keys ([75a4c4f](https://github.com/akira-io/laravel-hetzner/commit/75a4c4f0e7efb42526d34d6f7ace2f32e4d4172b))
- **http:** Stop paginating when next_page does not advance ([9bcb67e](https://github.com/akira-io/laravel-hetzner/commit/9bcb67e3e076a22a5cd4c25b1e9dab0c431d7333))
- **client:** Keep the api token out of dumps, serialization and exception chains ([6438cb0](https://github.com/akira-io/laravel-hetzner/commit/6438cb06e79910cc64582467799e04fa8dff2d0f))


### Features

- **http:** Map hetzner api errors and rate limits ([d69d829](https://github.com/akira-io/laravel-hetzner/commit/d69d829e9c2cc6bf0cf184b74f0708428746f9ba))
- **client:** Add the hetzner http client ([6758d6b](https://github.com/akira-io/laravel-hetzner/commit/6758d6b351c061905a9772b0f73013ec6d50aa9a))
- **http:** Paginate list endpoints lazily ([ef24e85](https://github.com/akira-io/laravel-hetzner/commit/ef24e8576b4b9487b2cdeb09b60ab685021a271c))
- **data:** Add server, server type and location data objects ([a544171](https://github.com/akira-io/laravel-hetzner/commit/a54417178edcfe0e531b4ac8208d2bafe1952140))
- **resources:** Read locations, server types and servers ([03753ba](https://github.com/akira-io/laravel-hetzner/commit/03753ba55b43a50ab62dbf793f3cb3a17631deb8))
- **metrics:** Read server metrics ([eb322e2](https://github.com/akira-io/laravel-hetzner/commit/eb322e244f92bd3954177b64d12b90ad05d1381a))
- **actions:** Read actions ([5ce3ca9](https://github.com/akira-io/laravel-hetzner/commit/5ce3ca9bfc77e20afd9ce0ae4d827a001c91af52))
- **client:** Add the hetzner entry point and facade ([4d066f6](https://github.com/akira-io/laravel-hetzner/commit/4d066f6123025eb3988850b22b599bec2f1bbcac))

