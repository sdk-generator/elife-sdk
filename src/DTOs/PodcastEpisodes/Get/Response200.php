<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodes\Get;

use \ElifeSDK\Collections\PodcastEpisodeSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public PodcastEpisodeSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}
