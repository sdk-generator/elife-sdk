<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetArticlesByIdResponse200, GetArticlesByIdResponse2002, GetArticlesByIdResponse404, GetArticlesByIdResponse410,
    GetArticlesResponse200, GetArticlesResponse404
};
use \ElifeSDK\Query\GetArticlesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ArticlesApi extends ElifeSDK
{
    public static function get(
        ?GetArticlesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetArticlesResponse200 {
        $connector = self::connection($connector);
        /** @var GetArticlesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/articles',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetArticlesResponse200::class, 404 => GetArticlesResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetArticlesByIdResponse200|GetArticlesByIdResponse2002 {
        $connector = self::connection($connector);
        /** @var GetArticlesByIdResponse200|GetArticlesByIdResponse2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/articles/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => ['application/vnd.elife.article-poa+json;version=4' => GetArticlesByIdResponse200::class, 'application/vnd.elife.article-vor+json;version=8' => GetArticlesByIdResponse2002::class], 404 => GetArticlesByIdResponse404::class, 410 => GetArticlesByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-poa+json;version=4, application/vnd.elife.article-vor+json;version=8'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
