<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Recommendations;

final class ByType extends \ElifeSDK\Client
{
    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/recommendations/{type}/{id}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\Recommendations\\ByType\\ById\\Get',
        'responseMediaType' => 'application/vnd.elife.recommendations+json;version=3',
    ];

    /**
     * Get a list of recommendations.
     */
    public function getById(\ElifeSDK\PathParams\Recommendations\ByType\ById $identifier, ?\ElifeSDK\Params\Query\Recommendations\ByType\ById\Get $query = null): \ElifeSDK\Responses\Recommendations\ByType\ById\Get
    {
        /** @var \ElifeSDK\Responses\Recommendations\ByType\ById\Get $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }
}
