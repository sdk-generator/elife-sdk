<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetEventsByIdResponse200, GetEventsByIdResponse404, GetEventsByIdResponse410, GetEventsResponse200,
    GetEventsResponse404
};
use \ElifeSDK\Query\GetEventsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class EventsApi extends ElifeSDK
{
    public static function get(
        ?GetEventsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetEventsResponse200 {
        $connector = self::connection($connector);
        /** @var GetEventsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/events',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetEventsResponse200::class, 404 => GetEventsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.event-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetEventsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetEventsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/events/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetEventsByIdResponse200::class, 404 => GetEventsByIdResponse404::class, 410 => GetEventsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.event+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
