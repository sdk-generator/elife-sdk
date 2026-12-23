<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Digests\ById\Put;
use \ElifeSDK\DTOs\Digests\ById\Get\{Response200 as Response2002, Response404 as Response4042, Response410};
use \ElifeSDK\DTOs\Digests\ById\Put\{Response400, Response403};
use \ElifeSDK\DTOs\Digests\Get\{Response200, Response404};
use \ElifeSDK\Query\GetDigestsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class DigestsApi extends ElifeSDK
{
    public static function get(
        ?GetDigestsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/digests',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.digest-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2002 {
        $connector = self::connection($connector);
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/digests/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response2002::class, 404 => Response4042::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.digest+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        Put $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/digests/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/vnd.elife.digest+json;version=1',
            requirements: [
                [
                    'api-key' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class, 403 => Response403::class],
            connector: self::connection($connector),
        );
    }
}
