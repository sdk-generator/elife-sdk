<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetProfilesByIdResponse200, GetProfilesByIdResponse404, GetProfilesByIdResponse410, GetProfilesResponse200,
    GetProfilesResponse404
};
use \ElifeSDK\Query\GetProfilesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ProfilesApi extends ElifeSDK
{
    public static function get(
        ?GetProfilesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetProfilesResponse200 {
        $connector = self::connection($connector);
        /** @var GetProfilesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/profiles',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetProfilesResponse200::class, 404 => GetProfilesResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.profile-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetProfilesByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetProfilesByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/profiles/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetProfilesByIdResponse200::class, 404 => GetProfilesByIdResponse404::class, 410 => GetProfilesByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.profile+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
