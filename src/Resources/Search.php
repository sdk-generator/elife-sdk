<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Search extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/search',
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
        'responseType' => '\\ElifeSDK\\Responses\\Search\\Get',
        'responseMediaType' => 'application/vnd.elife.search+json;version=2',
    ];

    /**
     * Search.
     */
    public function get(?\ElifeSDK\Params\Query\Search\Get $query = null): \ElifeSDK\Responses\Search\Get
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \ElifeSDK\Responses\Search\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
