<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get;

use \ElifeSDK\Collections\{GetPodcastEpisodesByNumberResponse200Chapters, PodcastEpisodeSnippetDe65200b08Sources};
use \ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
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

    #[Required, Items(min: 1)]
    public GetPodcastEpisodesByNumberResponse200Chapters $chapters;
}
