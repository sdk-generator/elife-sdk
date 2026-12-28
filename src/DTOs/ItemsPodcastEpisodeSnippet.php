<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ItemsPodcastEpisodeSnippet\Sources;
use \ElifeSDK\DTOs\ItemsPodcastEpisodeSnippet\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ItemsPodcastEpisodeSnippet extends DTO
{
    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public Sources $sources;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}
