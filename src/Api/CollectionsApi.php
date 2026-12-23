<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetCollectionsByIdResponse200, GetCollectionsByIdResponse404, GetCollectionsByIdResponse410,
    GetCollectionsResponse200, GetCollectionsResponse404
};
use \ElifeSDK\Query\GetCollectionsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class CollectionsApi extends ElifeSDK
{
    public static function get(
        ?GetCollectionsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCollectionsResponse200 {
        $connector = self::connection($connector);
        /** @var GetCollectionsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/collections',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetCollectionsResponse200::class, 404 => GetCollectionsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.collection-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCollectionsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetCollectionsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/collections/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetCollectionsByIdResponse200::class, 404 => GetCollectionsByIdResponse404::class, 410 => GetCollectionsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.collection+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
