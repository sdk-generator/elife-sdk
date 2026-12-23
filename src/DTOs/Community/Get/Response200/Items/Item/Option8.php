<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Community\Get\Response200\Items\Item;

use \ElifeSDK\Collections\PodcastEpisodeSnippet23a2f0eb61Sources;
use \ElifeSDK\DTOs\PodcastEpisodeSnippet23a2f0eb61\Image;
use \ElifeSDK\Enums\Community\Get\Response200\Items\Item\Option8Type;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Option8 extends DTO
{
    public Option8Type $type;

    #[Required]
    public Image $image;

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
