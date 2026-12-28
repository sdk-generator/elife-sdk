<?php
declare(strict_types=1);

namespace ElifeSDK\Api\Bioprotocol;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Bioprotocol\Article\ById\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ArticleApi extends ElifeSDK
{
    public static function getById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        return self::call(
            method: Methods::GET,
            uri: '/bioprotocol/article/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.bioprotocol+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
