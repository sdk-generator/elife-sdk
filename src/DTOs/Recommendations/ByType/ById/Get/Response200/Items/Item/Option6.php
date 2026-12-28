<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\DTOs\{ItemsPodcastEpisodeSnippet, PodcastEpisodeChapter};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option6 extends DTO
{
    #[Required]
    public PodcastEpisodeChapter $chapter;

    #[Required]
    public ItemsPodcastEpisodeSnippet $episode;

    #[Wire('type')]
    public const string TYPE = 'podcast-episode-chapter';
}
