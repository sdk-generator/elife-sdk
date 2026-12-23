<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetReviewedPreprintsByIdResponse200, GetReviewedPreprintsByIdResponse404, GetReviewedPreprintsByIdResponse410,
    GetReviewedPreprintsResponse200, GetReviewedPreprintsResponse404
};
use \ElifeSDK\Query\GetReviewedPreprintsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ReviewedPreprintsApi extends ElifeSDK
{
    public static function get(
        ?GetReviewedPreprintsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetReviewedPreprintsResponse200 {
        $connector = self::connection($connector);
        /** @var GetReviewedPreprintsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/reviewed-preprints',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetReviewedPreprintsResponse200::class, 404 => GetReviewedPreprintsResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.reviewed-preprint-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetReviewedPreprintsByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetReviewedPreprintsByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/reviewed-preprints/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetReviewedPreprintsByIdResponse200::class, 404 => GetReviewedPreprintsByIdResponse404::class, 410 => GetReviewedPreprintsByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.reviewed-preprint+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
