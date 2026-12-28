<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\JobAdverts\ById\Get\{Response200 as GetResponse200, Response404 as GetResponse404, Response410};
use \ElifeSDK\DTOs\JobAdverts\Get\{Response200, Response404};
use \ElifeSDK\Query\JobAdverts\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class JobAdvertsApi extends ElifeSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/job-adverts',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.job-advert-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        $connector = self::connection($connector);
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/job-adverts/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 404 => GetResponse404::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.job-advert+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
