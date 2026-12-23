<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\Collections\GetArticlesByIdRelatedResponse200;
use \ElifeSDK\DTO\{GetArticlesByIdRelatedResponse404, GetArticlesByIdRelatedResponse410};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ArticlesRelatedApi extends ElifeSDK
{
    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetArticlesByIdRelatedResponse200 {
        $connector = self::connection($connector);
        /** @var GetArticlesByIdRelatedResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/articles/{id}/related',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetArticlesByIdRelatedResponse200::class, 404 => GetArticlesByIdRelatedResponse404::class, 410 => GetArticlesByIdRelatedResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-related+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
