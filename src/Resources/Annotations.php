<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Annotations extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/annotations',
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
        'responseType' => '\\ElifeSDK\\Responses\\Annotations\\Get',
        'responseMediaType' => 'application/vnd.elife.annotation-list+json;version=1',
    ];

    /**
     * Get a list of annotations, sorted by date.
     */
    public function get(?\ElifeSDK\Params\Query\Annotations\Get $query = null): \ElifeSDK\Responses\Annotations\Get
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \ElifeSDK\Responses\Annotations\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
