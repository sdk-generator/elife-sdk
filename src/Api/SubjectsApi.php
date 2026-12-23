<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetSubjectsByIdResponse200, GetSubjectsByIdResponse404, GetSubjectsByIdResponse410, GetSubjectsResponse200,
    GetSubjectsResponse404
};
use \ElifeSDK\Query\GetSubjectsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class SubjectsApi extends ElifeSDK
{
    public static function get(
        ?GetSubjectsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetSubjectsResponse200 {
        $connector = self::connection($connector);
        /** @var GetSubjectsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subjects',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetSubjectsResponse200::class, 404 => GetSubjectsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.subject-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetSubjectsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetSubjectsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subjects/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetSubjectsByIdResponse200::class, 404 => GetSubjectsByIdResponse404::class, 410 => GetSubjectsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.subject+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
