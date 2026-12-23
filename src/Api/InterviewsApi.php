<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetInterviewsByIdResponse200, GetInterviewsByIdResponse404, GetInterviewsByIdResponse410, GetInterviewsResponse200,
    GetInterviewsResponse404
};
use \ElifeSDK\Query\GetInterviewsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class InterviewsApi extends ElifeSDK
{
    public static function get(
        ?GetInterviewsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetInterviewsResponse200 {
        $connector = self::connection($connector);
        /** @var GetInterviewsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/interviews',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetInterviewsResponse200::class, 404 => GetInterviewsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.interview-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetInterviewsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetInterviewsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/interviews/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetInterviewsByIdResponse200::class, 404 => GetInterviewsByIdResponse404::class, 410 => GetInterviewsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.interview+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
