<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Recommendations\ByType\ById\Get\{Response200, Response404};
use \ElifeSDK\Path\GetRecommendationsByTypeByIdPath;
use \ElifeSDK\Query\GetRecommendationsByTypeByIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class RecommendationsApi extends ElifeSDK
{
    public static function getByTypeAndId(
        GetRecommendationsByTypeByIdPath $path,
        ?GetRecommendationsByTypeByIdQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 404 => Response404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.recommendations+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
