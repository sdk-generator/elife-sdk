<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\Collections\GetMetricsByTypeByIdCitationsResponse200;
use \ElifeSDK\Path\GetMetricsByTypeByIdCitationsPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class MetricsCitationsApi extends ElifeSDK
{
    public static function getByTypeAndId(
        GetMetricsByTypeByIdCitationsPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetMetricsByTypeByIdCitationsResponse200 {
        $connector = self::connection($connector);
        return self::call(
            method: Methods::GET,
            uri: '/metrics/{type}/{id}/citations',
            path: $path,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetMetricsByTypeByIdCitationsResponse200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.metric-citations+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
