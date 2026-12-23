<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\GetHighlightsByListCurrentResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class HighlightsCurrentApi extends ElifeSDK
{
    public static function getByListModel(
        string $list,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetHighlightsByListCurrentResponse200 {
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
            responses: [200 => GetHighlightsByListCurrentResponse200::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.highlight-list+json;version=3'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
