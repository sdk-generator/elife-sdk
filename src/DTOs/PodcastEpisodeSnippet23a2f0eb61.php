<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PodcastEpisodeSnippet23a2f0eb61Sources;
use \ElifeSDK\DTOs\PodcastEpisodeSnippet23a2f0eb61\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class PodcastEpisodeSnippet23a2f0eb61 extends DTO
{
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
