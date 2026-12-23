<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetBlogArticlesByIdResponse200, GetBlogArticlesByIdResponse404, GetBlogArticlesByIdResponse410,
    GetBlogArticlesResponse200, GetBlogArticlesResponse404
};
use \ElifeSDK\Query\GetBlogArticlesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class BlogArticlesApi extends ElifeSDK
{
    public static function get(
        ?GetBlogArticlesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetBlogArticlesResponse200 {
        $connector = self::connection($connector);
        /** @var GetBlogArticlesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/blog-articles',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetBlogArticlesResponse200::class, 404 => GetBlogArticlesResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.blog-article-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetBlogArticlesByIdResponse200 {
        $connector = self::connection($connector);
        /** @var GetBlogArticlesByIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/blog-articles/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetBlogArticlesByIdResponse200::class, 404 => GetBlogArticlesByIdResponse404::class, 410 => GetBlogArticlesByIdResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.blog-article+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
