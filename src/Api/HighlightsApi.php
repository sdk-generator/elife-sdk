<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Highlights\ByListModel\Get\{Response200, Response404};
use \ElifeSDK\Query\GetHighlightsByListQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class HighlightsApi extends ElifeSDK
{
    public static function getByListModel(
        string $list,
        ?GetHighlightsByListQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/highlights/{list}',
            path: new UriParams(['list' => $list]),
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.highlight-list+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
