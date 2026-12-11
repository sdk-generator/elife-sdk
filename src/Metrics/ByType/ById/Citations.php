<?php

declare(strict_types=1);

namespace ElifeSDK\Metrics\ByType\ById;

final class Citations extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /metrics/{type}/{id}/citations [operationId: get.metrics.by.type.by.id.citations] */
    /**
     * Get citation metrics for a piece of content
     */
    public static function get(\ElifeSDK\PathParams\Metrics\ByType\ById\Citations $identifier): \ElifeSDK\Collections\ResponseArray
    {
        return self::client()->resource(\ElifeSDK\Resources\Metrics\ByType\ById\Citations::class)->get($identifier);
    }
}
