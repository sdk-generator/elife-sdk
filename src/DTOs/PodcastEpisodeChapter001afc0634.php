<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PodcastEpisodeChapter001afc0634 extends DTO
{
    #[Required]
    public PodcastEpisodeChapter05fc4c4f21 $chapter;

    #[Required]
    public PodcastEpisodeSnippet23a2f0eb61 $episode;

    #[Wire('type')]
    public const string TYPE = 'podcast-episode-chapter';
}
