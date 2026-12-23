<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\PodcastEpisodeSnippet23a2f0eb61Sources;
use \ElifeSDK\Enums\Type15;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class GetHighlightsByListCurrentResponse200ItemsItemItemOption9 extends DTO
{
    public Type15 $type;

    #[Required]
    public PodcastEpisodeSnippet23a2f0eb61Image $image;

    public string $impactStatement;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Items(min: 1)]
    public PodcastEpisodeSnippet23a2f0eb61Sources $sources;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}
