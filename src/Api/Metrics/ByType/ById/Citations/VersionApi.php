<?php
declare(strict_types=1);

namespace ElifeSDK\Api\Metrics\ByType\ById\Citations;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get\Response200;
use \ElifeSDK\Path\Metrics\ByType\ById\Citations\Version\ByVersion;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class VersionApi extends ElifeSDK
{
    public static function getByTypeAndIdAndVersion(
        ByVersion $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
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
            responses: [200 => Response200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.metric-citations+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
