<?php
declare(strict_types=1);

namespace ElifeSDK\Api\Articles\ById;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\Collections\Articles\ById\Related\Get\Response200;
use \ElifeSDK\DTOs\Articles\ById\Related\Get\{Response404, Response410};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class RelatedApi extends ElifeSDK
{
    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 404 => Response404::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-related+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
