<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetCommunityResponse200, GetCommunityResponse404};
use \ElifeSDK\Query\GetCommunityQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class CommunityApi extends ElifeSDK
{
    public static function get(
        ?GetCommunityQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCommunityResponse200 {
        $connector = self::connection($connector);
        /** @var GetCommunityResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/community',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetCommunityResponse200::class, 404 => GetCommunityResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.community-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
