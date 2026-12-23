<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetJobAdvertsByIdResponse200, GetJobAdvertsByIdResponse404, GetJobAdvertsByIdResponse410, GetJobAdvertsResponse200,
    GetJobAdvertsResponse404
};
use \ElifeSDK\Query\GetJobAdvertsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class JobAdvertsApi extends ElifeSDK
{
    public static function get(
        ?GetJobAdvertsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetJobAdvertsResponse200 {
        $connector = self::connection($connector);
        /** @var GetJobAdvertsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/job-adverts',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetJobAdvertsResponse200::class, 404 => GetJobAdvertsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.job-advert-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetJobAdvertsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetJobAdvertsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/job-adverts/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetJobAdvertsByIdResponse200::class, 404 => GetJobAdvertsByIdResponse404::class, 410 => GetJobAdvertsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.job-advert+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
