<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Metrics\ByType\ById;

final class Citations extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/metrics/{type}/{id}/citations',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Collections\\ResponseArray',
        'responseMediaType' => 'application/vnd.elife.metric-citations+json;version=1',
    ];

    /**
     * Get citation metrics for a piece of content
     */
    public function get(\ElifeSDK\PathParams\Metrics\ByType\ById\Citations $identifier): \ElifeSDK\Collections\ResponseArray
    {
        /** @var \ElifeSDK\Collections\ResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier);
        return $result;
    }
}
