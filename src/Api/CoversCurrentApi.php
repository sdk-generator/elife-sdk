<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\GetCoversCurrentResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class CoversCurrentApi extends ElifeSDK
{
    public static function get(
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCoversCurrentResponse200 {
        $connector = self::connection($connector);
        return self::call(
            method: Methods::GET,
            uri: '/covers/current',
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetCoversCurrentResponse200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.cover-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
