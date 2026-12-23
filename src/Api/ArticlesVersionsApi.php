<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\{
    Response200 as Response2002, Response2002 as Response20022, Response404 as Response4042, Response410 as Response4102
};
use \ElifeSDK\DTOs\Articles\ById\Versions\Get\{Response200, Response404, Response410};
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
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 404 => Response404::class, 410 => Response410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-history+json;version=2'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIdAndVersion(
        IdVersionPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2002|Response20022 {
        $connector = self::connection($connector);
        /** @var Response2002|Response20022 $result */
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
            responses: [200 => ['application/vnd.elife.article-poa+json;version=4' => Response2002::class, 'application/vnd.elife.article-vor+json;version=8' => Response20022::class], 404 => Response4042::class, 410 => Response4102::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.article-poa+json;version=4, application/vnd.elife.article-vor+json;version=8'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
