<?php
declare(strict_types=1);

namespace ElifeSDK\Api;

use \UnexpectedValueException;
use \ElifeSDK\ElifeSDK;
use \ElifeSDK\DTO\{
    GetPodcastEpisodesByNumberResponse200, GetPodcastEpisodesByNumberResponse404, GetPodcastEpisodesByNumberResponse410,
    GetPodcastEpisodesResponse200, GetPodcastEpisodesResponse404
};
use \ElifeSDK\Path\NumberPath;
use \ElifeSDK\Query\GetPodcastEpisodesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class PodcastEpisodesApi extends ElifeSDK
{
    public static function get(
        ?GetPodcastEpisodesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPodcastEpisodesResponse200 {
        $connector = self::connection($connector);
        /** @var GetPodcastEpisodesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/podcast-episodes',
            query: $query,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPodcastEpisodesResponse200::class, 404 => GetPodcastEpisodesResponse404::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.podcast-episode-list+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByNumber(
        NumberPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetPodcastEpisodesByNumberResponse200 {
        $connector = self::connection($connector);
        /** @var GetPodcastEpisodesByNumberResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/podcast-episodes/{number}',
            path: $path,
            requirements: [
                [],
                [
                    'api-key' => [],
                ],
            ],
            responses: [200 => GetPodcastEpisodesByNumberResponse200::class, 404 => GetPodcastEpisodesByNumberResponse404::class, 410 => GetPodcastEpisodesByNumberResponse410::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/vnd.elife.podcast-episode+json;version=1'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
