<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Interviews extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /interviews [operationId: get.interviews] */
    /**
     * Get a list of interviews, sorted by publication date.
     */
    public static function get(?\ElifeSDK\Params\Query\Interviews\Get $query = null): \ElifeSDK\Responses\Interviews\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Interviews::class)->get($query);
    }

    /** GET /interviews/{id} [operationId: get.interviews.by.id] */
    /**
     * Get an interview.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Interviews\ById\Get\InterviewsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Interviews::class)->getById($id);
    }
}
