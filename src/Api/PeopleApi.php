<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetPeopleByIdResponse200, GetPeopleByIdResponse404, GetPeopleByIdResponse410, GetPeopleResponse200,
    GetPeopleResponse404
};
use \ElifeSDK\Query\GetPeopleQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PeopleApi extends ElifeSDK
{
    public static function get(
        ?GetPeopleQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPeopleResponse200 {
        $connector = self::connection($connector);
        /** @var GetPeopleResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPeopleResponse200::class, 404 => GetPeopleResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.person-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPeopleByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetPeopleByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPeopleByIdResponse200::class, 404 => GetPeopleByIdResponse404::class, 410 => GetPeopleByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.person+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
