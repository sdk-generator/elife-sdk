<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\AnnualReports\ByYear\Get\{Response200 as GetResponse200, Response404 as GetResponse404, Response410};
use \ElifeSDK\DTOs\AnnualReports\Get\{Response200, Response404};
use \ElifeSDK\Path\AnnualReports\ByYear;
use \ElifeSDK\Query\AnnualReports\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class AnnualReportsApi extends ElifeSDK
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
            uri: '/annual-reports',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annual-report-list+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByYear(
        ByYear $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        $connector = self::connection($connector);
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/annual-reports/{year}',
            path: $path,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 404 => GetResponse404::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annual-report+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
