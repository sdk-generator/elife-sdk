<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetPressPackagesByIdResponse200, GetPressPackagesByIdResponse404, GetPressPackagesByIdResponse410,
    GetPressPackagesResponse200, GetPressPackagesResponse404
};
use \ElifeSDK\Query\GetPressPackagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PressPackagesApi extends ElifeSDK
{
    public static function get(
        ?GetPressPackagesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPressPackagesResponse200 {
        $connector = self::connection($connector);
        /** @var GetPressPackagesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/press-packages',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPressPackagesResponse200::class, 404 => GetPressPackagesResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.press-package-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPressPackagesByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetPressPackagesByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/press-packages/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPressPackagesByIdResponse200::class, 404 => GetPressPackagesByIdResponse404::class, 410 => GetPressPackagesByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.press-package+json;version=4'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
