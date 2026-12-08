<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Search extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /search [operationId: get.search] */
    /**
     * Search.
     */
    public static function get(?\ElifeSDK\Params\Query\Search\Get $query = null): \ElifeSDK\Responses\Search\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Search::class)->get($query);
    }
}
