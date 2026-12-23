<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{GetRecommendationsByTypeByIdResponse200, GetRecommendationsByTypeByIdResponse404};
use \ElifeSDK\Path\IdTypePath;
use \ElifeSDK\Query\GetRecommendationsByTypeByIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class RecommendationsApi extends ElifeSDK
{
    public static function getByTypeAndId(
        IdTypePath $path,
        ?GetRecommendationsByTypeByIdQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetRecommendationsByTypeByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetRecommendationsByTypeByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/recommendations/{type}/{id}',
            path: $path,
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetRecommendationsByTypeByIdResponse200::class, 404 => GetRecommendationsByTypeByIdResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.recommendations+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
