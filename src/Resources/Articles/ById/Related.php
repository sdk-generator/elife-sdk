<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Articles\ById;

final class Related extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/articles/{id}/related',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
            410 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Collections\\Responses\\Articles\\ById\\Related\\Get\\ByIdRelatedResponseArray',
        'responseMediaType' => 'application/vnd.elife.article-related+json;version=2',
    ];

    /**
     * Get related articles.
     */
    public function get(int $id): \ElifeSDK\Collections\Responses\Articles\ById\Related\Get\ByIdRelatedResponseArray
    {
        /** @var \ElifeSDK\Collections\Responses\Articles\ById\Related\Get\ByIdRelatedResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['id' => $id]);
        return $result;
    }
}
