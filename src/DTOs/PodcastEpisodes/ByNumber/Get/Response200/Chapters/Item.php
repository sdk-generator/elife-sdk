<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Chapters;

use \ElifeSDK\Collections\GetPodcastEpisodesByNumberResponse200ChaptersItemContent;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $impactStatement;

    public string $longTitle;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Range(min: 0)]
    public int $time;

    #[Required]
    public string $title;

    public GetPodcastEpisodesByNumberResponse200ChaptersItemContent $content;
}
