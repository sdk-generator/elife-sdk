<?php

declare(strict_types=1);

namespace ElifeSDK;

final class PodcastEpisodes extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /podcast-episodes [operationId: get.podcast-episodes] */
    /**
     * Get a list of episodes, sorted by number.
     */
    public static function get(?\ElifeSDK\Params\Query\PodcastEpisodes\Get $query = null): \ElifeSDK\Responses\PodcastEpisodes\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\PodcastEpisodes::class)->get($query);
    }

    /** GET /podcast-episodes/{number} [operationId: get.podcast-episodes.by.number] */
    /**
     * Get an episode.
     */
    public static function getByNumber(int $number): \ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get\PodcastEpisodesByNumberResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\PodcastEpisodes::class)->getByNumber($number);
    }
}
