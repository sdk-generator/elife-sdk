<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetPromotionalCollectionsByIdResponse200, GetPromotionalCollectionsByIdResponse404,
    GetPromotionalCollectionsByIdResponse410, GetPromotionalCollectionsResponse200, GetPromotionalCollectionsResponse404
};
use \ElifeSDK\Query\GetPromotionalCollectionsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PromotionalCollectionsApi extends ElifeSDK
{
    public static function get(
        ?GetPromotionalCollectionsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPromotionalCollectionsResponse200 {
        $connector = self::connection($connector);
        /** @var GetPromotionalCollectionsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/promotional-collections',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPromotionalCollectionsResponse200::class, 404 => GetPromotionalCollectionsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.promotional-collection-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPromotionalCollectionsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetPromotionalCollectionsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/promotional-collections/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPromotionalCollectionsByIdResponse200::class, 404 => GetPromotionalCollectionsByIdResponse404::class, 410 => GetPromotionalCollectionsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.promotional-collection+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
