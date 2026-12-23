<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetMetricsByTypeByIdByMetricResponse200, GetMetricsByTypeByIdByMetricResponse404};
use \ElifeSDK\Path\IdMetricTypePath;
use \ElifeSDK\Query\GetMetricsByTypeByIdByMetricQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class MetricsApi extends ElifeSDK
{
    public static function getByTypeAndIdAndMetric(
        IdMetricTypePath $path,
        ?GetMetricsByTypeByIdByMetricQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetMetricsByTypeByIdByMetricResponse200 {
        $connector = self::connection($connector);
        /** @var GetMetricsByTypeByIdByMetricResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/metrics/{type}/{id}/{metric}',
            path: $path,
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetMetricsByTypeByIdByMetricResponse200::class, 404 => GetMetricsByTypeByIdByMetricResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.metric-time-period+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
