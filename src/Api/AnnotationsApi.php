<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetAnnotationsResponse200, GetAnnotationsResponse404};
use \ElifeSDK\Query\GetAnnotationsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class AnnotationsApi extends ElifeSDK
{
    public static function get(
        GetAnnotationsQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetAnnotationsResponse200 {
        $connector = self::connection($connector);
        /** @var GetAnnotationsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/annotations',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetAnnotationsResponse200::class, 404 => GetAnnotationsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.annotation-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
