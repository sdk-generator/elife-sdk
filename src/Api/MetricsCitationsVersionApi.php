<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\Collections\GetMetricsByTypeByIdCitationsVersionByVersionResponse200;
use \ElifeSDK\Path\GetMetricsByTypeByIdCitationsVersionByVersionPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class MetricsCitationsVersionApi extends ElifeSDK
{
    public static function getByTypeAndIdAndVersion(
        GetMetricsByTypeByIdCitationsVersionByVersionPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetMetricsByTypeByIdCitationsVersionByVersionResponse200 {
        $connector = self::connection($connector);
        return self::call(
            method: Methods::GET,
            uri: '/metrics/{type}/{id}/citations/version/{version}',
            path: $path,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetMetricsByTypeByIdCitationsVersionByVersionResponse200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.metric-citations+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
