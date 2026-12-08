<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Collections extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /collections [operationId: get.collections] */
    /**
     * Get a list of collections, sorted by date.
     */
    public static function get(?\ElifeSDK\Params\Query\Collections\Get $query = null): \ElifeSDK\Responses\Collections\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Collections::class)->get($query);
    }

    /** GET /collections/{id} [operationId: get.collections.by.id] */
    /**
     * Get a collection.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Collections\ById\Get\CollectionsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Collections::class)->getById($id);
    }
}
