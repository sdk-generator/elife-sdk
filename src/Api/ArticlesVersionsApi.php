<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetArticlesByIdVersionsByVersionResponse200, GetArticlesByIdVersionsByVersionResponse2002,
    GetArticlesByIdVersionsByVersionResponse404, GetArticlesByIdVersionsByVersionResponse410,
    GetArticlesByIdVersionsResponse200, GetArticlesByIdVersionsResponse404, GetArticlesByIdVersionsResponse410
};
use \ElifeSDK\Path\IdVersionPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ArticlesVersionsApi extends ElifeSDK
{
    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetArticlesByIdVersionsResponse200 {
        $connector = self::connection($connector);
        /** @var GetArticlesByIdVersionsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/articles/{id}/versions',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetArticlesByIdVersionsResponse200::class, 404 => GetArticlesByIdVersionsResponse404::class, 410 => GetArticlesByIdVersionsResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-history+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIdAndVersion(
        IdVersionPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetArticlesByIdVersionsByVersionResponse200|GetArticlesByIdVersionsByVersionResponse2002 {
        $connector = self::connection($connector);
        /** @var GetArticlesByIdVersionsByVersionResponse200|GetArticlesByIdVersionsByVersionResponse2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/articles/{id}/versions/{version}',
            path: $path,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => ['application/vnd.elife.article-poa+json;version=4' => GetArticlesByIdVersionsByVersionResponse200::class, 'application/vnd.elife.article-vor+json;version=8' => GetArticlesByIdVersionsByVersionResponse2002::class], 404 => GetArticlesByIdVersionsByVersionResponse404::class, 410 => GetArticlesByIdVersionsByVersionResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-poa+json;version=4, application/vnd.elife.article-vor+json;version=8'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
