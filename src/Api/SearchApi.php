<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetSearchResponse200, GetSearchResponse404};
use \ElifeSDK\Query\GetSearchQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class SearchApi extends ElifeSDK
{
    public static function get(
        GetSearchQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetSearchResponse200 {
        $connector = self::connection($connector);
        /** @var GetSearchResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/search',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetSearchResponse200::class, 404 => GetSearchResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.search+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
