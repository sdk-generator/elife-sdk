<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Covers\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Collections\PodcastEpisodeSnippet23a2f0eb61Sources;
use \ElifeSDK\DTOs\PodcastEpisodeSnippet23a2f0eb61\Image;
use \ElifeSDK\Enums\Covers\Current\Get\Response200\Items\Item\Item\Option7Type;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Option7 extends DTO
{
    public Option7Type $type;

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
