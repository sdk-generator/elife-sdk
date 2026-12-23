<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetCoversResponse200, GetCoversResponse404};
use \ElifeSDK\Query\GetCoversQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class CoversApi extends ElifeSDK
{
    public static function get(
        ?GetCoversQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCoversResponse200 {
        $connector = self::connection($connector);
        /** @var GetCoversResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/covers',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetCoversResponse200::class, 404 => GetCoversResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.cover-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
