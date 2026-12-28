<?php
declare(strict_types=1);

namespace ElifeSDK\Api\Highlights\ByListModel;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class CurrentApi extends ElifeSDK
{
    public static function getByListModel(
        string $list,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        return self::call(
            method: Methods::GET,
            uri: '/highlights/{list}/current',
            path: new UriParams(['list' => $list]),
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => Response200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.highlight-list+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
