<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\DTOs\{ItemsPodcastEpisodeSnippet, PodcastEpisodeChapter};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option10 extends DTO
{
    #[Required]
    public PodcastEpisodeChapter $chapter;

    #[Required]
    public ItemsPodcastEpisodeSnippet $episode;

    #[Wire('type')]
    public const string TYPE = 'podcast-episode-chapter';
}
