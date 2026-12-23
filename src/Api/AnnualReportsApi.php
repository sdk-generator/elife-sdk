<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\AnnualReports\ByYear\Get\{Response200 as Response2002, Response404 as Response4042, Response410};
use \ElifeSDK\DTOs\AnnualReports\Get\{Response200, Response404};
use \ElifeSDK\Path\YearPath;
use \ElifeSDK\Query\GetAnnualReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class AnnualReportsApi extends ElifeSDK
{
    public static function get(
        ?GetAnnualReportsQuery $query = null,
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
        YearPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2002 {
        $connector = self::connection($connector);
        /** @var Response2002 $result */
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
            responses: [200 => Response2002::class, 404 => Response4042::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annual-report+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
