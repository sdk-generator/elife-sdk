# eLife SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/elife-sdk.svg)](https://packagist.org/packages/sdk-generator/elife-sdk)

**The eLife journal's articles, preprints and magazine content as typed PHP, no API key.**

Research articles (VOR and POA), reviewed preprints, subjects, collections, digests, interviews, podcasts, events, people and search from the [eLife API](https://api.elifesciences.org), with typed response models. The API is open and needs no key.

> Unofficial. Not affiliated with, endorsed by or supported by eLife Sciences Publications, Ltd. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/elife-sdk:^0.5.0"
```

## Quick start

Read the subject list. The operation sets the versioned Accept header for this resource.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \ElifeSDK\Api\SubjectsApi;
use \SDKRuntime\Connector;

$connector = new Connector(SubjectsApi::SERVERS[0]['url'], http_errors: true);

$subjects = SubjectsApi::get(connector: $connector);
echo $subjects->total, " subjects\n";
foreach ($subjects->items as $subject) {
    echo $subject->name, "\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 48 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/elife-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `ElifeSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\ElifeSDK\ElifeSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

Shared records such as [`IIIFImage`](docs/OPERATIONS.md#dto-imports) live directly under `ElifeSDK\DTOs`.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

48 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `articles` | 5 |
| `digests` | 3 |
| `metrics` | 3 |
| `annual-reports` | 2 |
| `blog-articles` | 2 |
| `collections` | 2 |
| `covers` | 2 |
| `events` | 2 |
| `highlights` | 2 |
| `interviews` | 2 |

## Good to know

- The API is open; eLife asks heavy users to be considerate. Cache what you can.
- Article content (abstracts, bodies) is a typed tree of blocks (paragraphs, sections, figures, tables...): each block is its own model.
- Answers are versioned media types: the SDK reads the newest version of each, as a client that names none receives it.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://api.elifesciences.org/documentation/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
