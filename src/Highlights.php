<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Highlights extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /highlights/{list} [operationId: get.highlights.by.list] */
    /**
     * Get highlights list.
     */
    public static function getByListResource(string $list_, ?\ElifeSDK\Params\Query\Highlights\ByListResource\Get $query = null): \ElifeSDK\Responses\Highlights\ByListResource\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Highlights::class)->getByListResource($list_, $query);
    }
}
