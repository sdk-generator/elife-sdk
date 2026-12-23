<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\DTOs\{PodcastEpisodeChapter05fc4c4f21, PodcastEpisodeSnippet23a2f0eb61};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option6 extends DTO
{
    #[Required]
    public PodcastEpisodeChapter05fc4c4f21 $chapter;

    #[Required]
    public PodcastEpisodeSnippet23a2f0eb61 $episode;

    #[Wire('type')]
    public const string TYPE = 'podcast-episode-chapter';
}
