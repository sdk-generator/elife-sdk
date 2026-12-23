<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetDigestsByIdResponse200, GetDigestsByIdResponse404, GetDigestsByIdResponse410, GetDigestsResponse200,
    GetDigestsResponse404, PutDigestsByIdBody, PutDigestsByIdResponse400, PutDigestsByIdResponse403
};
use \ElifeSDK\Query\GetDigestsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class DigestsApi extends ElifeSDK
{
    public static function get(
        ?GetDigestsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetDigestsResponse200 {
        $connector = self::connection($connector);
        /** @var GetDigestsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/digests',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetDigestsResponse200::class, 404 => GetDigestsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.digest-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetDigestsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetDigestsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/digests/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetDigestsByIdResponse200::class, 404 => GetDigestsByIdResponse404::class, 410 => GetDigestsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.digest+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        PutDigestsByIdBody $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/digests/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/vnd.elife.digest+json;version=1',
            requirements: [
                [
                    'api-key' => [],
                ],
            ],
            responses: [204 => null, 400 => PutDigestsByIdResponse400::class, 403 => PutDigestsByIdResponse403::class],
            connector: self::connection($connector),
        );
    }
}
