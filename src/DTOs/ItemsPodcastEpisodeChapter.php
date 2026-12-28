<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ItemsPodcastEpisodeChapter extends DTO
{
    #[Required]
    public PodcastEpisodeChapter $chapter;

    #[Required]
    public ItemsPodcastEpisodeSnippet $episode;

    #[Wire('type')]
    public const string TYPE = 'podcast-episode-chapter';
}
