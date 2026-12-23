<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PodcastEpisodeSnippetDe65200b08Sources;
use \ElifeSDK\DTOs\PodcastEpisodeSnippetDe65200b08\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class PodcastEpisodeSnippetDe65200b08 extends DTO
{
    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Items(min: 1)]
    public PodcastEpisodeSnippetDe65200b08Sources $sources;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}
