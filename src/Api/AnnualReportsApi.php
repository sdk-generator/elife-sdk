<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetAnnualReportsByYearResponse200, GetAnnualReportsByYearResponse404, GetAnnualReportsByYearResponse410,
    GetAnnualReportsResponse200, GetAnnualReportsResponse404
};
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
    ): GetAnnualReportsResponse200 {
        $connector = self::connection($connector);
        /** @var GetAnnualReportsResponse200 $result */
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
            responses: [200 => GetAnnualReportsResponse200::class, 404 => GetAnnualReportsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annual-report-list+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByYear(
        YearPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetAnnualReportsByYearResponse200 {
        $connector = self::connection($connector);
        /** @var GetAnnualReportsByYearResponse200 $result */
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
            responses: [200 => GetAnnualReportsByYearResponse200::class, 404 => GetAnnualReportsByYearResponse404::class, 410 => GetAnnualReportsByYearResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annual-report+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
