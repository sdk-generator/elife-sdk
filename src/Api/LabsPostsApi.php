<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetLabsPostsByIdResponse200, GetLabsPostsByIdResponse404, GetLabsPostsByIdResponse410, GetLabsPostsResponse200,
    GetLabsPostsResponse404
};
use \ElifeSDK\Query\GetLabsPostsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class LabsPostsApi extends ElifeSDK
{
    public static function get(
        ?GetLabsPostsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetLabsPostsResponse200 {
        $connector = self::connection($connector);
        /** @var GetLabsPostsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/labs-posts',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetLabsPostsResponse200::class, 404 => GetLabsPostsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.labs-post-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetLabsPostsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetLabsPostsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/labs-posts/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetLabsPostsByIdResponse200::class, 404 => GetLabsPostsByIdResponse404::class, 410 => GetLabsPostsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.labs-post+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
